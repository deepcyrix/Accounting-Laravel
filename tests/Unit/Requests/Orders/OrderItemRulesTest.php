<?php

use App\Http\Requests\Orders\OrderStoreRequest;
use App\Http\Requests\Orders\OrderUpdateRequest;
use App\Livewire\Inflows\OrderComponents\OrderItemInput;
use App\Models\Inflows\OrderItemBreakdown;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Support\OrderCatalog;
use Illuminate\Container\Container;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Routing\Route;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Illuminate\Validation\PresenceVerifierInterface;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\In;
use Illuminate\Validation\Validator;
use Mockery\MockInterface;

/*
|--------------------------------------------------------------------------
| Executable gate for the order particulars FormRequests
|--------------------------------------------------------------------------
|
| tests/Feature/Requests/Orders/OrderRequestTest.php CANNOT run: a Feature test
| dies at tests/TestCase.php:19 on the sqlite connection (no test database, 18
| models hardcode protected $connection = 'mysql2'). It is kept because it is the
| honest record of what the requests must do against a real database, and it is
| where the cross-organization and re-parenting cases belong -- both of those
| need rows to be real.
|
| This file is the substitute gate, and unlike a structural-only gate it can
| FAIL. It builds a genuine Illuminate\Validation\Validator by hand -- a real
| translator, a real validator factory, and a fake PresenceVerifier standing in
| for the database -- so every rule below is exercised exactly as a POST would
| exercise it, with no application boot and no database:
|
|   - the exists rule is asked for the table AND the extra where conditions, so
|     the organization clause is observed in the query, not inferred from a
|     string;
|   - min/max are exercised with values that pass under a length comparison and
|     fail under a numeric one, and vice versa, so "a bounded rule must carry
|     numeric" is proven rather than assumed. Note it is PRESENCE that is
|     load-bearing, not position: Validator::getSize() looks for the rule by name
|     over the attribute's whole rule list. The brief's original "must precede"
|     test was inert -- reordering the rules broke only that one assertion;
|   - the breakdown-sum closure is invoked by the validator itself, over a real
|     wildcard-expanded item_group;
|   - rulesForOrder() is called for real, with its one query mocked, so the method
|     a controller and the Feature test both use is executed rather than
|     transcribed.
|
| What CANNOT be covered here, and is not faked:
|   - a foreign organization_id actually being absent from product_items (that is
|     a database fact; the Feature test owns it).
|
*/

/**
 * An auth stub, so auser() resolves without booting the app.
 */
class StubAuth
{
    public function __construct(private int $organizationId) {}

    public function user(): object
    {
        return new class($this->organizationId)
        {
            public function __construct(public int $active_organization_id) {}
        };
    }
}

/**
 * A presence verifier that answers for the catalog tables from memory.
 *
 * It exists so the `exists` rule can be run without a database, and it is
 * deliberately ORG AWARE: a row only exists for the organization named in the
 * extra where conditions. That makes it a real oracle -- if the org clause were
 * dropped from the rule, a foreign id would resolve as existing and the test
 * that must reject it would fail.
 */
class StubPresenceVerifier implements PresenceVerifierInterface
{
    /** @var array<int, array{collection: mixed, column: mixed, value: mixed, extra: array<mixed>}> */
    public array $calls = [];

    /** @param array<int, int> $ids existing (id => organization_id) pairs */
    public function __construct(private array $ids = [], private ?int $organizationId = null) {}

    public function getCount($collection, $column, $value, $excludeId = null, $idColumn = null, array $extra = [])
    {
        $this->calls[] = compact('collection', 'column', 'value', 'extra');

        // Scalar document fields reach this verifier too, not just the catalog
        // rows: 'customer_id' => exists:customers,id and 'project_id' =>
        // exists:projects,id are carried from SalesOrderStoreRequest. They are not
        // organization scoped, so they pass on existence alone. Without this,
        // every line-item test would fail on customer_id and the real assertion
        // would be lost behind scalar noise.
        $unscopedTables = ['customers' => DOCUMENT_CUSTOMER_ID, 'projects' => DOCUMENT_PROJECT_ID];

        if (isset($unscopedTables[$collection]) && (int) $value === $unscopedTables[$collection]) {
            return 1;
        }

        $owner = $this->ids[(int) $value] ?? null;

        if ($owner === null) {
            return 0;
        }

        $askedFor = $extra['organization_id'] ?? $this->organizationId;

        return $askedFor !== null && (int) $askedFor === $owner ? 1 : 0;
    }

    public function getMultiCount($collection, $column, array $values, array $extra = [])
    {
        return (int) count(array_filter(
            $values,
            fn ($value) => $this->getCount($collection, $column, $value, null, null, $extra) >= 1
        ));
    }
}

const ACTIVE_ORGANIZATION_ID = 4242;

/** Ids the stub presence verifier treats as existing for the scalar exists rules. */
const DOCUMENT_CUSTOMER_ID = 3;
const DOCUMENT_PROJECT_ID = 4;

/** The product_items ids that exist, mapped to the organization that owns them. */
function catalogRows(): array
{
    return [
        7 => ACTIVE_ORGANIZATION_ID,
        8 => 9999,
    ];
}

$previousContainer = null;

beforeEach(function () use (&$previousContainer) {
    $previousContainer = Container::getInstance();

    // rules() calls auser() for the organization scope, and auser() is
    // auth()->user(). auth() resolves Illuminate\Contracts\Auth\Factory -- not
    // the 'auth' string binding -- so that contract is what has to be provided.
    $container = new Container;
    $container->instance(AuthFactory::class, new StubAuth(ACTIVE_ORGANIZATION_ID));

    Container::setInstance($container);
});

afterEach(function () use (&$previousContainer) {
    Container::setInstance($previousContainer);
});

/**
 * The request under test, carrying a payload and already prepared.
 *
 * prepareForValidation() is protected, so it is reached by reflection -- it is
 * the same call Illuminate\Http\Request's lifecycle makes, and running it is not
 * optional: `numeric` rejects "1,250.00" and only the preparation makes a
 * comma formatted cost a number.
 */
function orderRequest(array $payload = [], ?string $routeName = null, ?Container $container = null): OrderStoreRequest
{
    $request = new OrderStoreRequest;
    $request->setContainer($container ?? Container::getInstance());

    if ($routeName !== null) {
        $route = new Route(['POST'], 'particulars', []);
        $route->name($routeName);

        $request->setRouteResolver(fn () => $route);
    }

    $request->merge(array_merge(documentFields(), $payload));

    (new ReflectionMethod($request, 'prepareForValidation'))->invoke($request);

    return $request;
}

/**
 * A real Validator over a real rules() array, with the database stood in for.
 */
function validate(OrderStoreRequest $request, ?StubPresenceVerifier $verifier = null): Validator
{
    $factory = new Factory(new Translator(new ArrayLoader, 'en'));
    $factory->setPresenceVerifier($verifier ?? new StubPresenceVerifier(catalogRows(), ACTIVE_ORGANIZATION_ID));

    return $factory->make($request->all(), $request->rules(), $request->messages());
}

/**
 * A valid particulars row, overridable per test.
 */
function row(array $overrides = []): array
{
    return array_merge([
        'id' => null,
        'item_id' => 7,
        'item' => 'Steel Rebar 12mm',
        'description' => 'Grade 40 deformed bar',
        'quantity' => 2,
        'unit_cost_display' => '450.75',
        'breakdowns' => [],
    ], $overrides);
}

/** A valid one-line item_group, overridable per test. */
function itemGroup(array $overrides = []): array
{
    return [row($overrides)];
}

/**
 * The scalar document fields a real POST always carries.
 *
 * OrderStoreRequest validates these alongside the line items, because it replaced
 * SalesOrderStoreRequest and three of them back NOT NULL columns on sales_orders.
 * Tests about the line items pass this envelope so a scalar failure cannot be
 * mistaken for a line-item failure.
 */
function documentFields(array $overrides = []): array
{
    return array_merge([
        'date' => '2026-10-01',
        'status' => 'draft',
        'customer_id' => DOCUMENT_CUSTOMER_ID,
    ], $overrides);
}

function breakdown(string $description, $qty, $id = null): array
{
    return ['id' => $id, 'description' => $description, 'qty' => $qty];
}

function failedKeys(OrderStoreRequest $request, ?StubPresenceVerifier $verifier = null): array
{
    $validator = validate($request, $verifier);

    return $validator->fails() ? $validator->errors()->keys() : [];
}

// ------------------------------------------------------------------- structure

test('rules cover every payload key the component posts, and no others', function () {
    $rules = orderRequest()->rules();

    // The scalar document fields come first: they were carried from the
    // SalesOrderStoreRequest pair this class replaces, and date/status/customer_id
    // back NOT NULL columns on sales_orders. total_amount is deliberately absent --
    // it is now derived server-side from the persisted line amounts.
    expect(array_keys($rules))->toBe([
        'date',
        'status',
        'customer_id',
        'project_id',
        'organization_branch_id',
        'code_optional',
        'item_group',
        'item_group.*.item_id',
        'item_group.*.item',
        'item_group.*.description',
        'item_group.*.quantity',
        'item_group.*.unit_cost_display',
        'item_group.*.breakdowns',
        'item_group.*.breakdowns.*.description',
        'item_group.*.breakdowns.*.qty',
        // Merged in from getSignatoryRules(), exactly as the SalesOrderStoreRequest
        // pair this class replaces did. These are pipe-string rules, not arrays.
        'signatories',
        'signatories.*.sign_title',
        'signatories.*.sign_name',
        'signatories.*.sign_position',
    ]);

    // The browser no longer supplies a total, so there is nothing to validate.
    expect($rules)->not->toHaveKey('total_amount')
        ->and($rules)->not->toHaveKey('so_lines');

    // The store request is context free, so it must not reach for the order. A
    // rule here would be an ownership check with no order to check against.
    expect($rules)->not->toHaveKey('item_group.*.id')
        ->and($rules)->not->toHaveKey('item_group.*.breakdowns.*.id');
});

test('item_group.*.breakdowns is declared once, carrying only nullable and array', function () {
    // The plan declared this key TWICE -- once as nullable|array and once with a
    // cross-field closure -- and PHP keeps the LAST assignment for a duplicate
    // key, so the first declaration was dead. If the key is ever split again one
    // declaration silently wins, which is not a compile error, so it is pinned.
    //
    // There is no third rule: the sum guard that used to reject a row whose
    // breakdowns exceeded its quantity was removed deliberately. A breakdown
    // records how a line was actually executed, so more logged hours than were
    // ordered is a real thing to record, not a typo to block.
    $rules = orderRequest()->rules()['item_group.*.breakdowns'];

    expect($rules)->toBe(['nullable', 'array']);
});

test('the row rules match the component rows key for key', function () {
    // OrderItemInput's blankRow() and hydrateRow() fix the key set. A rename on
    // either side turns a posted value into a silently unvalidated one, so the
    // two lists are compared rather than assumed.
    $request = orderRequest();
    $component = new OrderItemInput;
    $component->addRow();

    $postedKeys = array_keys($component->items[0]);
    $ruledKeys = [
        'item_id' => 'item_group.*.item_id',
        'item' => 'item_group.*.item',
        'description' => 'item_group.*.description',
        'quantity' => 'item_group.*.quantity',
        'unit_cost_display' => 'item_group.*.unit_cost_display',
    ];

    foreach ($ruledKeys as $posted => $ruleKey) {
        expect($postedKeys)->toContain($posted)
            ->and($request->rules())->toHaveKey($ruleKey);
    }

    // Derived columns the component computes itself. They are posted but must
    // never be trusted: 'id' and 'subtotal'/'unit_cost' are exactly the fields a
    // crafted payload uses, and the server derives the money.
    foreach (['id', 'unit_cost', 'subtotal'] as $derived) {
        expect($postedKeys)->toContain($derived);
    }

    expect($request->rules())->not->toHaveKeys([
        'item_group.*.unit_cost',
        'item_group.*.subtotal',
    ]);
});

test('the request authorizes unconditionally and leaves authorization to the policy', function () {
    expect(orderRequest()->authorize())->toBeTrue();
});

// -------------------------------------------------------- catalog table mapping

test('catalogTable follows the route name, for both modules', function () {
    // THE integration point with OrderCatalog. moduleCategory() would return null
    // for these names and the catalog would silently fall back to product_items,
    // so every Job Order save would be validated against the wrong table. This is
    // executable with no database, which is why it is here and not only in
    // tests/Unit/Support/OrderCatalogTest.php.
    expect(orderRequest()->catalogTable())->toBe('product_items')
        ->and(orderRequest(routeName: 'portal.sales-orders.store')->catalogTable())->toBe('product_items')
        ->and(orderRequest(routeName: 'portal.job-orders.store')->catalogTable())->toBe('service_items')
        ->and(orderRequest(routeName: 'portal.job-orders.update')->catalogTable())->toBe('service_items')
        ->and(orderRequest(routeName: 'portal.job-orders')->catalogTable())->toBe('service_items');
});

test('catalogTable agrees with OrderCatalog for every order route name', function () {
    // Belt and braces: whatever forModule() does, the request must not re-derive.
    foreach (['sales-orders', 'job-orders'] as $module) {
        foreach (['index', 'store', 'update', 'edit', 'show', 'destroy'] as $action) {
            $routeName = "portal.{$module}.{$action}";

            expect(orderRequest(routeName: $routeName)->catalogTable())
                ->toBe(OrderCatalog::forModule($routeName)['table'], $routeName);
        }
    }
});

test('a request with no route falls back to the sales catalog', function () {
    // $this->route() is null outside a routed request; the ?? must not hand null
    // to forModule()'s string type.
    expect(orderRequest()->route())->toBeNull()
        ->and(orderRequest()->catalogTable())->toBe('product_items');
});

// ---------------------------------------------------------------- numeric bounds

/**
 * Every bounded rule set from one request, store and update alike.
 *
 * The update rules are included because rulesForLines() calls rules() and then
 * ADDS two keys: a bound introduced on the update path would be just as
 * length-compared as one on the store path.
 *
 * @return array<string, array<int, mixed>>
 */
function boundedRuleSets(): array
{
    $store = orderRequest()->rules();

    $update = new OrderUpdateRequest;
    $update->setContainer(Container::getInstance());

    return $store + $update->rulesForLines(new EloquentCollection([orderLine(11)]));
}

test('a rule that bounds a number also carries numeric, on the store and the update path', function () {
    // The mechanism, stated precisely: Illuminate\Validation\Validator::getSize()
    // picks a numeric comparison over mb_strlen() by looking for a rule NAMED
    // Numeric, Integer or Decimal on the same attribute -- a lookup over ALL of
    // that attribute's rules. So it is the PRESENCE of numeric that matters and
    // its position does not.
    //
    // This replaced a test that asserted the ordering ("numeric precedes min and
    // max wherever both appear"). That test was inert: moving numeric after the
    // bounds broke only that one assertion while all 50 behavioural tests stayed
    // green, and worse, with no numeric present it looped zero times and passed
    // silently -- marked risky by PHPUnit -- so it failed in exactly the direction
    // that mattered least. Verified rather than argued: see the task report.
    //
    // The behavioural half is 'min is a numeric comparison, so a zero or
    // sub-cent value is rejected' below, which uses the discriminating values.
    $unbounded = [];

    foreach (boundedRuleSets() as $key => $rules) {
        // The signatory rules arrive from getSignatoryRules() as pipe-delimited
        // STRINGS, not arrays, so normalise before inspecting them.
        $rules = array_map(
            fn ($rule) => is_string($rule) ? explode('|', $rule) : $rule,
            (array) $rules
        );

        if (in_array('array', $rules, true) || in_array('string', $rules, true)) {
            // A bound on a string is a character count and a bound on an array is
            // a row count; both are correct as they are, and 'numeric' would be
            // wrong on either. Only a bound on a NUMBER is at risk.
            continue;
        }

        $bounded = array_filter($rules, fn ($rule) => is_string($rule) && preg_match('/^(min|max):/', $rule) === 1);

        if ($bounded === []) {
            continue;
        }

        // 'integer' counts too: Validator::$numericRules is ['Numeric', 'Integer',
        // 'Decimal'], so an integer rule already forces the numeric comparison.
        if (array_intersect(['numeric', 'integer', 'decimal'], $rules) === []) {
            $unbounded[] = $key;
        }
    }

    // Not toBe([]): an empty collection of offenders must be distinguishable from
    // a collection that was never built, which is the failure mode being fixed.
    expect($unbounded)->toBe([], 'a bound with no numeric rule compares string length');
});

test('every numeric bound is 0.01, never 0', function () {
    // min is inclusive, so min:0 admits a zero-quantity, zero-cost line. The row
    // would then only be caught by the order total guard, which reports a failure
    // about the whole order rather than the line the user has to fix.
    $bounds = [];

    foreach (orderRequest()->rules() as $key => $rules) {
        foreach ($rules as $rule) {
            if (is_string($rule) && preg_match('/^(min|max):/', $rule) === 1) {
                $bounds["{$key} {$rule}"] = $rule;
            }
        }
    }

    expect($bounds)->toBe([
        // code_optional is a scalar document field carried from
        // SalesOrderStoreRequest: a 30 character reference code.
        'code_optional max:30' => 'max:30',
        'item_group min:1' => 'min:1',
        'item_group.*.item max:255' => 'max:255',
        'item_group.*.description max:255' => 'max:255',
        'item_group.*.quantity min:0.01' => 'min:0.01',
        'item_group.*.unit_cost_display min:0.01' => 'min:0.01',
        'item_group.*.unit_cost_display max:999999999999999.99' => 'max:999999999999999.99',
        'item_group.*.breakdowns.*.description max:255' => 'max:255',
    ]);
});

test('min is a numeric comparison, so a zero or sub-cent value is rejected', function () {
    // THE test for the numeric rule. Under a length comparison each of these
    // passes: '0' is one character and '0.001' is five, and 1 >= 0.01.
    $accepted = [];

    foreach (['0', '0.001', '-5', ''] as $unitCost) {
        $keys = failedKeys(orderRequest(['item_group' => itemGroup([
            'unit_cost_display' => $unitCost,
        ])]));

        if (! in_array('item_group.0.unit_cost_display', $keys, true)) {
            $accepted[] = $unitCost;
        }
    }

    expect($accepted)->toBe([], 'these unit costs were accepted');
});

test('min is inclusive at exactly one cent', function () {
    expect(failedKeys(orderRequest(['item_group' => itemGroup(['unit_cost_display' => '0.01'])])))
        ->toBe([])
        ->and(failedKeys(orderRequest(['item_group' => itemGroup(['quantity' => '0.01'])])))->toBe([]);
});

test('quantity rejects zero and negatives the same way', function () {
    $accepted = [];

    foreach ([0, '0', '0.009', -3] as $quantity) {
        $keys = failedKeys(orderRequest(['item_group' => itemGroup(['quantity' => $quantity])]));

        if (! in_array('item_group.0.quantity', $keys, true)) {
            $accepted[] = var_export($quantity, true);
        }
    }

    expect($accepted)->toBe([], 'these quantities were accepted');
});

test('max is a numeric comparison, so a value past the ceiling is rejected', function () {
    // 1e15 as a STRING is 18 characters, and 18 <= 999999999999999.99, so a
    // length comparison accepts it. Only the numeric comparison rejects it.
    $tooBig = failedKeys(orderRequest(['item_group' => itemGroup([
        'unit_cost_display' => '1000000000000000.00',
    ])]));

    expect($tooBig)->toContain('item_group.0.unit_cost_display')
        // Comfortably inside the ceiling. The exact ceiling is NOT asserted: the
        // preparation round trip goes through a double, and (float) of
        // 999999999999999.99 rounds up to 1000000000000000, so the last two
        // cents of the bound are unreachable. Reported in the task report.
        ->and(failedKeys(orderRequest(['item_group' => itemGroup([
            'unit_cost_display' => '9999999999.99',
        ])])))->toBe([]);
});

test('a non numeric unit cost and a non numeric quantity are both rejected', function () {
    expect(failedKeys(orderRequest(['item_group' => itemGroup(['unit_cost_display' => 'abc'])])))
        ->toContain('item_group.0.unit_cost_display')
        ->and(failedKeys(orderRequest(['item_group' => itemGroup(['quantity' => 'two'])])))
        ->toContain('item_group.0.quantity');
});

test('a blank description and a missing item are both rejected', function () {
    expect(failedKeys(orderRequest(['item_group' => itemGroup(['description' => ''])])))
        ->toContain('item_group.0.description')
        ->and(failedKeys(orderRequest(['item_group' => itemGroup(['item' => ''])])))
        ->toContain('item_group.0.item');
});

test('an empty item_group is rejected and a single row is accepted', function () {
    expect(failedKeys(orderRequest(['item_group' => []])))->toContain('item_group')
        ->and(failedKeys(orderRequest(['item_group' => itemGroup()])))->toBe([])
        ->and(failedKeys(orderRequest([])))->toContain('item_group');
});

test('a well formed multi line payload passes, so the rules do not over reach', function () {
    // Every row is checked independently, so a rule that leaks across rows -- a
    // closure closing over the wrong index, a min read from row 0 -- shows up
    // here as a rejection rather than as a false negative in one row.
    expect(failedKeys(orderRequest(['item_group' => [
        itemGroup()[0],
        row([
            'item' => 'Site Supervision',
            'quantity' => '1',
            'unit_cost_display' => '1,200.50',
            'breakdowns' => [breakdown('week one', '1')],
        ]),
    ]])))->toBe([]);
});

// ------------------------------------------------------------ organization scope

test('item_id carries an exists scoped to the active organization', function () {
    $exists = orderRequest()->rules()['item_group.*.item_id'][2];

    expect($exists)->toBeInstanceOf(Exists::class)
        // The string form is the form the validator itself parses
        // (ValidationRuleParser::prepareRule casts a query-less rule object to
        // string), so this asserts the shipped query, not a guess at it.
        ->and((string) $exists)->toBe('exists:product_items,id,organization_id,"4242"');
});

test('the organization clause follows the active organization, not a constant', function () {
    Container::getInstance()->instance(AuthFactory::class, new StubAuth(777));

    expect((string) orderRequest()->rules()['item_group.*.item_id'][2])
        ->toBe('exists:product_items,id,organization_id,"777"');
});

test('an item_id owned by another organization is rejected', function () {
    // catalogRows() maps id 8 to organization 9999 and id 7 to the active one.
    // The stub verifier honours only the organization the query asks about, so
    // this fails if and only if the org clause is absent.
    $verifier = new StubPresenceVerifier(catalogRows(), ACTIVE_ORGANIZATION_ID);

    expect(failedKeys(orderRequest(['item_group' => itemGroup(['item_id' => 8])]), $verifier))
        ->toContain('item_group.0.item_id')
        ->and(failedKeys(orderRequest(['item_group' => itemGroup(['item_id' => 7])]), $verifier))->toBe([])
        // Nothing in the catalog at all.
        ->and(failedKeys(orderRequest(['item_group' => itemGroup(['item_id' => 424242])]), $verifier))
        ->toContain('item_group.0.item_id');
});

test('the organization clause reaches the query that is asked for', function () {
    $verifier = new StubPresenceVerifier(catalogRows(), ACTIVE_ORGANIZATION_ID);

    // A Validator is lazy: nothing queries until fails()/passes() runs it.
    validate(orderRequest(['item_group' => itemGroup(['item_id' => 7])]), $verifier)->fails();

    // The scalar exists rules (customers, projects) also reach the verifier, so
    // filter to the catalog call rather than asserting it is the only one.
    $catalogCalls = array_values(array_filter(
        $verifier->calls,
        fn (array $call) => in_array($call['collection'], ['product_items', 'service_items'], true)
    ));

    expect($catalogCalls)->toHaveCount(1)
        ->and($catalogCalls[0]['collection'])->toBe('product_items')
        ->and($catalogCalls[0]['column'])->toBe('id')
        ->and($catalogCalls[0]['value'])->toBe(7)
        ->and($catalogCalls[0]['extra'])->toHaveKey('organization_id')
        ->and((int) $catalogCalls[0]['extra']['organization_id'])->toBe(ACTIVE_ORGANIZATION_ID);
});

test('a job order validates its item_id against the service catalog', function () {
    $request = orderRequest(
        ['item_group' => itemGroup()],
        'portal.job-orders.store'
    );
    $verifier = new StubPresenceVerifier(catalogRows(), ACTIVE_ORGANIZATION_ID);

    expect(failedKeys($request, $verifier))->toBe([]);

    // The scalar exists rules query the verifier first, so pick out the catalog
    // call rather than assuming it is the first one.
    $catalogCall = array_values(array_filter(
        $verifier->calls,
        fn (array $call) => in_array($call['collection'], ['product_items', 'service_items'], true)
    ))[0] ?? null;

    expect($catalogCall)->not->toBeNull()
        ->and($catalogCall['collection'])->toBe('service_items')
        ->and($catalogCall['extra'])->toHaveKey('organization_id');
});

// ------------------------------------------------------------ breakdown sum rule

test('breakdown quantities are NOT summed against the line quantity', function () {
    // The sum guard was removed deliberately: a breakdown records how a line was
    // actually executed, so a supervisor logging 7 hours against an ordered 5 is a
    // real thing to record, not a typo to block. These three pin that the rule is
    // genuinely gone rather than merely absent from the visible messages -- a
    // closure that still ran but failed differently would pass a message check.
    expect(failedKeys(orderRequest(['item_group' => itemGroup([
        'quantity' => 2,
        'breakdowns' => [breakdown('logged late', 5)],
    ])])))->toBe([]);

    // Far over, several rows in.
    expect(failedKeys(orderRequest(['item_group' => itemGroup([
        'quantity' => 1,
        'breakdowns' => [breakdown('a', 99), breakdown('b', 99)],
    ])])))->toBe([]);

    // A decimal split that float addition would have mangled.
    expect(failedKeys(orderRequest(['item_group' => itemGroup([
        'quantity' => '0.3',
        'breakdowns' => [breakdown('x', '0.1'), breakdown('y', '0.2')],
    ])])))->toBe([]);
});

test('the breakdown shape itself is still validated after the sum guard went', function () {
    // Removing the cross-field guard must not have removed the per-breakdown
    // rules: a 255 character cap and a numeric quantity are still enforced, so a
    // garbage breakdown row is still rejected on its own merits.
    expect(failedKeys(orderRequest(['item_group' => itemGroup([
        'breakdowns' => [breakdown(str_repeat('x', 256), 1)],
    ])])))->toContain('item_group.0.breakdowns.0.description');

    expect(failedKeys(orderRequest(['item_group' => itemGroup([
        'breakdowns' => [breakdown('fine', 'abc')],
    ])])))->toContain('item_group.0.breakdowns.0.qty');

    expect(failedKeys(orderRequest(['item_group' => itemGroup([
        'breakdowns' => [breakdown('fine', 1)],
    ])])))->toBe([]);
});

// -------------------------------------------------------- prepareForValidation

test('prepareForValidation parses a comma formatted cost into a number', function () {
    // `numeric` is is_numeric() under the hood, and is_numeric('1,250.00') is
    // false, so without this the mask the component writes would be rejected by
    // the request. Asserted in both directions below.
    $request = orderRequest(['item_group' => itemGroup(['unit_cost_display' => '1,250.00'])]);

    // A STRING, deliberately: a float here makes min/max hand BigNumber::of() a
    // float, which emits a deprecation on every save. See the test below.
    expect($request->input('item_group.0.unit_cost_display'))->toBe('1250.00')
        ->and(failedKeys($request))->toBe([]);
});

test('without the preparation a comma formatted cost is not numeric', function () {
    // The same rules, fed the raw string, so the parse is demonstrably load
    // bearing rather than incidental.
    $raw = new OrderStoreRequest;

    $unprepared = new Factory(new Translator(new ArrayLoader, 'en'));
    $unprepared->setPresenceVerifier(new StubPresenceVerifier(catalogRows(), ACTIVE_ORGANIZATION_ID));
    $result = $unprepared->make(
        ['item_group' => itemGroup(['unit_cost_display' => '1,250.00'])],
        $raw->rules(),
        $raw->messages()
    );

    expect($result->fails())->toBeTrue()
        ->and($result->errors()->keys())->toContain('item_group.0.unit_cost_display')
        ->and($result->errors()->first('item_group.0.unit_cost_display'))
        ->toBe('Unit Cost field must be numeric.');
});

test('validating a form shaped payload emits no deprecation', function () {
    // Validator::getSize() hands min/max to brick/math's BigNumber::of(), which
    // emits a deprecation for a float argument and is scheduled for removal in
    // 0.15. Laravel logs a deprecation as a WARNING, so a float reaching min or
    // max writes a warning to the log on every order save. prepareForValidation
    // therefore hands the rules a decimal STRING.
    $notices = [];
    set_error_handler(function (int $level, string $message) use (&$notices) {
        $notices[] = $message;

        return true;
    }, E_ALL);

    try {
        $keys = failedKeys(orderRequest(['item_group' => [
            row(),
            row(['unit_cost_display' => '1,234,567.89', 'quantity' => '3.5']),
        ]]));
    } finally {
        restore_error_handler();
    }

    expect($keys)->toBe([])
        ->and($notices)->toBe([]);
});

test('prepareForValidation rounds to two decimals and leaves every other key alone', function () {
    $request = orderRequest(['item_group' => [
        itemGroup()[0],
        row([
            'unit_cost_display' => '1,234,567.891',
            'quantity' => '2',
            'item' => 'unchanged',
        ]),
        ['item' => 'a row with no unit cost key'],
    ]]);

    expect($request->input('item_group.0.unit_cost_display'))->toBe('450.75')
        ->and($request->input('item_group.1.unit_cost_display'))->toBe('1234567.89')
        ->and($request->input('item_group.1.quantity'))->toBe('2')
        ->and($request->input('item_group.1.item'))->toBe('unchanged')
        ->and($request->input('item_group.2'))->toBe(['item' => 'a row with no unit cost key']);
});

test('prepareForValidation leaves a payload with no item_group alone', function () {
    // prepareForValidation only rewrites the unit cost display strings inside
    // item_group. The scalar document fields ride along untouched -- they are
    // merged by the helper, not added by prepareForValidation.
    expect(orderRequest(['item_group' => 'not an array'])->all())
        ->toBe(array_merge(documentFields(), ['item_group' => 'not an array']))
        ->and(orderRequest([])->all())->toBe(documentFields());
});

// ---------------------------------------------------------------------- messages

test('messages name the failures a user can act on', function () {
    $messages = orderRequest()->messages();

    expect($messages)->toHaveKeys([
        'item_group.required',
        'item_group.min',
        'item_group.*.item_id.required',
        'item_group.*.item_id.exists',
        'item_group.*.item.max',
        'item_group.*.description.max',
        'item_group.*.quantity.min',
        'item_group.*.unit_cost_display.min',
        'item_group.*.unit_cost_display.max',
    ]);
});

test('a failure renders the message the request supplies', function () {
    // Not a tautology: the wildcard key must resolve to the concrete row, which
    // is what the view's @error / the 422 payload will show.
    $validator = validate(orderRequest(['item_group' => itemGroup(['quantity' => 0])]));

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->first('item_group.0.quantity'))
        ->toBe('Quantity must be greater than zero.');
});

test('the catalog model behind the table is the one the component queries', function () {
    // The rules and the picker must agree on the catalog, or a row the UI allowed
    // would be rejected on save.
    expect(OrderCatalog::forModule('portal.sales-orders.store')['model'])->toBe(ProductItem::class)
        ->and(OrderCatalog::forModule('portal.job-orders.store')['model'])
        ->not->toBe(ProductItem::class);
});

// ------------------------------------------------------- update ownership rules

/*
| rulesForOrder() is the method a controller and the Feature test both call, and
| all it does beyond rulesForLines() is one query:
| $order->salesOrderItems()->with('itemBreakdowns')->get(). That query is mocked
| at the bottom of this section, so rulesForOrder() is executed rather than
| transcribed -- which is what makes the re-parenting invariant below provable here
| and not only in a Feature test that cannot run.
|
| rulesForLines() takes the lines as an argument, so everything above it is driven
| with unsaved models and pre-loaded relations: nothing queries, and every value
| below is one the save path would then use as an updateOrCreate where-clause.
*/

function orderLine(int $id, array $breakdowns = []): SalesOrderItem
{
    $line = new SalesOrderItem;
    $line->forceFill(['id' => $id, 'sales_order_id' => 99, 'item' => 'Steel Rebar 12mm']);

    $line->setRelation('itemBreakdowns', new EloquentCollection(
        array_map(fn (array $row) => tap(new OrderItemBreakdown)->forceFill($row), $breakdowns)
    ));

    return $line;
}

/**
 * An order whose salesOrderItems() relation returns these lines, without a query.
 *
 * @param  array<int, SalesOrderItem>  $lines
 * @return SalesOrder&MockInterface
 */
function orderWithLines(array $lines): SalesOrder
{
    $relation = Mockery::mock(HasMany::class);
    $relation->shouldReceive('with')->andReturnSelf();
    $relation->shouldReceive('get')->andReturn(new EloquentCollection($lines));

    $order = Mockery::mock(SalesOrder::class)->makePartial();
    $order->shouldReceive('salesOrderItems')->andReturn($relation);

    return $order;
}

/**
 * A request validating this payload against the update rules OF THIS ORDER.
 *
 * The same two calls tests/Feature/Requests/Orders/OrderRequestTest.php makes, in
 * the same order, so what that test asserts is exercised here even though it cannot
 * run there.
 *
 * @param  array<int, SalesOrderItem>  $lines
 */
function validateUpdateForOrder(array $payload, array $lines): array
{
    $request = new OrderUpdateRequest;
    $request->setContainer(Container::getInstance());
    $request->merge(array_merge(documentFields(), $payload));

    (new ReflectionMethod($request, 'prepareForValidation'))->invoke($request);

    $rules = $request->rulesForOrder(orderWithLines($lines));

    $factory = new Factory(new Translator(new ArrayLoader, 'en'));
    $factory->setPresenceVerifier(new StubPresenceVerifier(catalogRows(), ACTIVE_ORGANIZATION_ID));

    $validator = $factory->make($request->all(), $rules, $request->messages());

    return [$request, $rules, $validator];
}

/**
 * The update rules for a two line order, over a posted payload.
 *
 * @param  array<int, SalesOrderItem>  $lines
 */
function validateUpdate(array $payload, array $lines): Validator
{
    $request = new OrderUpdateRequest;
    $request->setContainer(Container::getInstance());
    $request->merge(array_merge(documentFields(), $payload));

    (new ReflectionMethod($request, 'prepareForValidation'))->invoke($request);

    $factory = new Factory(new Translator(new ArrayLoader, 'en'));
    $factory->setPresenceVerifier(new StubPresenceVerifier(catalogRows(), ACTIVE_ORGANIZATION_ID));

    return $factory->make(
        $request->all(),
        $request->rulesForLines(new EloquentCollection($lines)),
        $request->messages()
    );
}

test('the update rules are the store rules plus the two ownership rules', function () {
    $request = new OrderUpdateRequest;
    $request->setContainer(Container::getInstance());

    $store = $request->rules();
    $update = $request->rulesForLines(new EloquentCollection([orderLine(11)]));

    // Nothing from the store may be lost: these are the same module's two entry
    // points and they must not disagree about the row itself.
    $missing = array_values(array_diff(array_keys($store), array_keys($update)));

    expect($missing)->toBe([], 'store rules dropped by the update rules')
        ->and($update)->toHaveKeys(['item_group.*.id', 'item_group.*.breakdowns.*.id'])
        // And the update must not be a subset: a caller that validated with
        // rules() on an update gets no ownership check at all.
        ->and(array_keys($update))->toHaveCount(count($store) + 2)
        ->and($request->messages())->toHaveKey('item_group.*.id.in');
});

test('a line id that belongs to the order is accepted', function () {
    expect(validateUpdate(['item_group' => itemGroup(['id' => 11])], [orderLine(11)])->fails())->toBeFalse();
});

test('a line id belonging to another order is rejected', function () {
    // The hole the legacy save path had: this id becomes
    // updateOrCreate(['id' => 12], ['sales_order_id' => 99, ...]), which MOVES
    // line 12 onto order 99 and then prunes whatever order 99 no longer lists.
    // Line 13 is not among the order's own lines.
    $validator = validateUpdate(
        ['item_group' => itemGroup(['id' => 13])],
        [orderLine(11), orderLine(12, [['id' => 5, 'description' => 'a', 'qty' => '1']])]
    );

    expect($validator->fails())->toBeTrue('a foreign line id was accepted')
        ->and($validator->errors()->keys())->toContain('item_group.0.id')
        // The custom text, not the framework's: it is what tells the user to
        // reload rather than that they typed a wrong number.
        ->and($validator->errors()->first('item_group.0.id'))
        ->toBe('One of the items no longer belongs to this order. Reload the page and try again.');
});

test('a null line id for a newly added row is accepted', function () {
    $validator = validateUpdate(['item_group' => itemGroup(['id' => null])], [orderLine(11)]);

    expect($validator->fails())->toBeFalse('errors: '.implode(', ', $validator->errors()->keys()));
});

test('an order with no lines yet accepts new rows and rejects every id', function () {
    expect(validateUpdate(['item_group' => itemGroup(['id' => null])], [])->fails())->toBeFalse()
        ->and(validateUpdate(['item_group' => itemGroup(['id' => 11])], [])->fails())->toBeTrue();
});

test('a line id that is a non numeric string is rejected by the integer rule', function () {
    $validator = validateUpdate(['item_group' => itemGroup(['id' => '11 or 12'])], [orderLine(11)]);

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->keys())->toContain('item_group.0.id');
});

test('a breakdown id on its own line is accepted', function () {
    $line = orderLine(11, [['id' => 31, 'description' => 'mine', 'qty' => '2']]);

    $validator = validateUpdate(['item_group' => itemGroup([
        'id' => 11,
        'quantity' => '5',
        'breakdowns' => [breakdown('mine', '2', 31)],
    ])], [$line]);

    expect($validator->fails())->toBeFalse('errors: '.implode(', ', $validator->errors()->keys()));
});

test('a breakdown id belonging to a different line is rejected', function () {
    // The same order, so a per-order check would pass this. Ownership is per LINE.
    $mine = orderLine(11);
    $theirs = orderLine(12, [['id' => 31, 'description' => 'theirs', 'qty' => '1']]);

    $validator = validateUpdate(['item_group' => itemGroup([
        'id' => 11,
        'quantity' => '5',
        'breakdowns' => [breakdown('stolen', '1', 31)],
    ])], [$mine, $theirs]);

    expect($validator->fails())->toBeTrue('a foreign breakdown id was accepted')
        ->and($validator->errors()->keys())->toContain('item_group.0.breakdowns.0.id')
        ->and($validator->errors()->first('item_group.0.breakdowns.0.id'))
        ->toBe('This breakdown could not be verified against its line. Reload the page and try again.');
});

test('a breakdown id on a newly added line is rejected, because a new line owns none', function () {
    $line = orderLine(11, [['id' => 31, 'description' => 'on the saved line', 'qty' => '1']]);

    $validator = validateUpdate(['item_group' => itemGroup([
        'id' => null,
        'quantity' => '2',
        'breakdowns' => [breakdown('spliced', '1', 31)],
    ])], [$line]);

    expect($validator->fails())->toBeTrue('a breakdown id on a new line was accepted')
        ->and($validator->errors()->keys())->toContain('item_group.0.breakdowns.0.id');
});

test('a breakdown id that exists nowhere is rejected', function () {
    expect(validateUpdate(['item_group' => itemGroup([
        'id' => 11,
        'breakdowns' => [breakdown('ghost', '1', 999)],
    ])], [orderLine(11)])->fails())->toBeTrue();
});

test('a null breakdown id is always accepted', function () {
    // A new breakdown row on an existing line. If this failed, adding a breakdown
    // to a saved order would be impossible.
    $line = orderLine(11, [['id' => 31, 'description' => 'existing', 'qty' => '1']]);

    $validator = validateUpdate(['item_group' => itemGroup([
        'id' => 11,
        'quantity' => '5',
        'breakdowns' => [breakdown('brand new', '1', null)],
    ])], [$line]);

    expect($validator->fails())->toBeFalse('errors: '.implode(', ', $validator->errors()->keys()));
});

test('the breakdown guard checks the breakdown against ITS OWN row line', function () {
    // Row 0 posts line 11's own breakdown; row 1 posts line 11's breakdown too but
    // claims to be line 12. Reading the posted row's id (rather than the first
    // row's, or the persisted order) is what separates these two.
    $mine = orderLine(11, [['id' => 31, 'description' => 'a', 'qty' => '1']]);
    $theirs = orderLine(12);

    $validator = validateUpdate(['item_group' => [
        row(['id' => 11, 'quantity' => '5', 'breakdowns' => [breakdown('a', '1', 31)]]),
        row(['id' => 12, 'quantity' => '5', 'breakdowns' => [breakdown('a', '1', 31)]]),
    ]], [$mine, $theirs]);

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->keys())->toBe(['item_group.1.breakdowns.0.id']);
});

test('the update rules keep the org scope and the ownership checks', function () {
    // Adding the two ownership rules must not have replaced anything, and the
    // breakdown sum guard must NOT be back: over-allocated breakdowns are
    // accepted here exactly as they are on the store path.
    $validator = validateUpdate(['item_group' => itemGroup([
        'id' => 11,
        'item_id' => 8,
        'quantity' => '1',
        'breakdowns' => [breakdown('logged late', '5')],
    ])], [orderLine(11)]);

    expect($validator->fails())->toBeTrue()   // item_id 8 belongs to another org
        ->and($validator->errors()->keys())->toContain('item_group.0.item_id')
        ->and($validator->errors()->keys())->not->toContain('item_group.0.breakdowns');
});

// --------------------------------------------- rulesForOrder(): the re-parenting gate

/*
| The two tests below are the executable mirror of
| tests/Feature/Requests/Orders/OrderRequestTest.php's "rejects a line id belonging
| to a different order", which cannot run. They call rulesForOrder() -- the same
| method the Feature test calls, with its query mocked -- against the same payload
| shape, and they assert the premise as well as the conclusion: the foreign id has
| to be in the request and the ownership rule has to be in the rule set, or the
| error below could mean nothing.
*/

test('rulesForOrder scopes the line ids to the order it was given', function () {
    [$request, $rules, $validator] = validateUpdateForOrder(
        ['item_group' => itemGroup(['id' => 11])],
        [orderLine(11)]
    );

    expect($rules)->toHaveKey('item_group.*.id')
        ->and($rules['item_group.*.id'][0])->toBe('nullable')
        ->and($rules['item_group.*.id'][1])->toBe('integer')
        ->and($rules['item_group.*.id'][2])->toBeInstanceOf(In::class)
        ->and($validator->fails())->toBeFalse('errors: '.implode(', ', $validator->errors()->keys()));
});

test('rulesForOrder rejects a posted line id that belongs to another order', function () {
    // The cross-order re-parenting hole. The legacy save path used this id as the
    // updateOrCreate where-clause -- updateOrCreate(['id' => $si->id ?? ''], ...) --
    // so a crafted payload MOVED another order's line onto this one and the
    // trailing whereNotIn then deleted the victim's children.
    [$request, $rules, $validator] = validateUpdateForOrder(
        ['item_group' => itemGroup(['id' => 13])],
        [orderLine(11), orderLine(12, [['id' => 5, 'description' => 'a', 'qty' => '1']])]
    );

    // The premise: the foreign id really reached the request, and the ownership
    // rule really is part of what it is validated against.
    expect($request->input('item_group.0.id'))->toBe(13)
        ->and($rules)->toHaveKey('item_group.*.id');

    expect($validator->fails())->toBeTrue('a foreign line id was accepted')
        ->and($validator->errors()->keys())->toContain('item_group.0.id')
        ->and($validator->errors()->first('item_group.0.id'))
        ->toBe('One of the items no longer belongs to this order. Reload the page and try again.');
});

test('rulesForOrder is the store rule set plus the two ownership rules and nothing else', function () {
    // rulesForOrder() could quietly stop delegating and start building its own
    // array; this pins that it is rulesForLines(rules()) and not a fork of it.
    [, $rules] = validateUpdateForOrder(['item_group' => itemGroup(['id' => 11])], [orderLine(11)]);

    $store = orderRequest()->rules();

    expect(array_keys($rules))->toBe([...array_keys($store), 'item_group.*.id', 'item_group.*.breakdowns.*.id']);
});

// ------------------------------------------------ exact sum arithmetic and numbering

test('a decimal breakdown split that only float error would reject is accepted', function () {
    // 0.1 + 0.2 is 0.30000000000000004 as a double, so summing in binary floating
    // point and comparing with > called a perfectly legitimate 0.3 split
    // over-allocated and refused to save it. Same float-precision class of bug the
    // request already avoids for the unit cost.
    expect(failedKeys(orderRequest(['item_group' => itemGroup([
        'quantity' => '0.3',
        'breakdowns' => [breakdown('first tenth', '0.1'), breakdown('second tenth', '0.2')],
    ])])))->toBe([])
        ->and(failedKeys(orderRequest(['item_group' => itemGroup([
            'quantity' => '1',
            'breakdowns' => [breakdown('a', '0.1'), breakdown('b', '0.2'), breakdown('c', '0.7')],
        ])])))->toBe([]);
});

test('a JSON float quantity is normalised to a decimal string before the bounds run', function () {
    // A form POST can only deliver strings, but a JSON body decodes 2.5 as a real
    // float, and Validator::getSize()'s trim() hands a non-string straight
    // through to BigNumber::of(), which deprecates a float argument. The unit cost
    // is already normalised; quantity was the remaining way in.
    $request = orderRequest(['item_group' => itemGroup(['quantity' => 2.5])]);

    expect($request->input('item_group.0.quantity'))->toBe('2.5')
        ->and(failedKeys($request))->toBe([])
        // The artifact case: (string) of 0.1 + 0.2 as a double snaps back to 0.3.
        ->and(orderRequest(['item_group' => itemGroup(['quantity' => 0.30000000000000004])])
            ->input('item_group.0.quantity'))->toBe('0.3');
});

test('quantity normalisation leaves a posted string exactly as typed', function () {
    // Not a rewrite: the type change must not reformat what the user entered, so a
    // masked input re-rendering old() shows what they typed.
    expect(orderRequest(['item_group' => itemGroup(['quantity' => '007.500'])])
        ->input('item_group.0.quantity'))->toBe('007.500');
});

test('validating a JSON shaped float payload emits no deprecation', function () {
    // The companion to the string payload test above, for the field that arrives
    // as a float. Without the normalisation this is a warning in the log on every
    // JSON order save.
    $notices = [];
    set_error_handler(function (int $level, string $message) use (&$notices) {
        $notices[] = $message;

        return true;
    }, E_ALL);

    try {
        $keys = failedKeys(orderRequest(['item_group' => itemGroup([
            'quantity' => 2.5,
            'unit_cost_display' => '1,234,567.89',
        ])]));
    } finally {
        restore_error_handler();
    }

    expect($keys)->toBe([])
        ->and($notices)->toBe([]);
});

// ------------------------------------------------- scalar document field rules

test('the scalar document fields are still validated, not just the line items', function () {
    // OrderStoreRequest replaced SalesOrderStoreRequest, which validated these.
    // date, status and customer_id back NOT NULL columns on sales_orders, so
    // dropping their rules turns a missing field into a database error surfaced
    // as the generic "Something went wrong" flash rather than a message naming
    // the field. This pins that the rules came along with the replacement.
    $rules = orderRequest()->rules();

    expect($rules)->toHaveKeys(['date', 'status', 'customer_id', 'project_id', 'organization_branch_id', 'code_optional']);
});

test('a missing or malformed date is rejected by name', function () {
    // Every payload here carries a valid line item, so a failure can only come
    // from the scalar field under test.
    $line = ['item_group' => itemGroup()];

    expect(failedKeys(orderRequest($line + ['date' => null])))
        ->toContain('date')
        ->and(failedKeys(orderRequest($line + ['date' => 'not a date'])))->toContain('date')
        ->and(failedKeys(orderRequest($line + ['date' => '2026-10-01'])))->toBe([]);
});

test('a status outside draft and sent is rejected by name', function () {
    $line = ['item_group' => itemGroup()];

    expect(failedKeys(orderRequest($line + ['status' => 'approved'])))
        ->toContain('status')
        ->and(failedKeys(orderRequest($line + ['status' => null])))->toContain('status')
        ->and(failedKeys(orderRequest($line + ['status' => 'sent'])))->toBe([]);
});

test('a missing customer is rejected by name', function () {
    $line = ['item_group' => itemGroup()];

    expect(failedKeys(orderRequest($line + ['customer_id' => null])))->toContain('customer_id')
        ->and(failedKeys(orderRequest($line + ['customer_id' => 999999])))->toContain('customer_id')
        ->and(failedKeys(orderRequest($line + ['customer_id' => DOCUMENT_CUSTOMER_ID])))->toBe([]);
});

test('a reference code over thirty characters or with a stray character is rejected', function () {
    // Mirrors the pattern the four create/edit forms already set client-side
    // (maxlength="30" and the same character class), so a crafted POST cannot
    // bypass what the browser would have refused.
    $line = ['item_group' => itemGroup()];

    expect(failedKeys(orderRequest($line + ['code_optional' => str_repeat('a', 31)])))
        ->toContain('code_optional')
        ->and(failedKeys(orderRequest($line + ['code_optional' => 'bad!code'])))->toContain('code_optional')
        ->and(failedKeys(orderRequest($line + ['code_optional' => 'SO-2026_01 (a)'])))->toBe([])
        ->and(failedKeys(orderRequest($line + ['code_optional' => null])))->toBe([]);
});

test('total_amount is not validated because the browser no longer supplies it', function () {
    // It is derived from the persisted line amounts server-side, so accepting a
    // posted value would be trusting a field that has no legitimate source.
    $rules = orderRequest()->rules();

    expect($rules)->not->toHaveKey('total_amount')
        ->and(failedKeys(orderRequest(['item_group' => itemGroup(), 'total_amount' => 'not a number'])))
        ->toBe([]);
});

test('the signatory rules survive the return that ends the item_group block', function () {
    // rules() assigns $rules and finishes with `return array_merge($rules,
    // getSignatoryRules())`. An earlier edit left a bare `return [` in place of
    // `$rules = [`, which made that final array_merge unreachable: PHPStan caught
    // it as "code above always terminates", and the signatory rules silently
    // vanished from every order POST. Pinned here because a signature check that
    // nothing asserts is a signature that disappears without complaint.
    $rules = orderRequest()->rules();

    expect($rules)->toHaveKeys([
        'signatories',
        'signatories.*.sign_title',
        'signatories.*.sign_name',
        'signatories.*.sign_position',
    ]);

    expect($rules['signatories.*.sign_name'])->toContain('required_with:signatories.*.sign_title');
});
