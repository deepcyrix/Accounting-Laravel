<?php

use App\Http\Requests\Orders\OrderStoreRequest;
use App\Http\Requests\Orders\OrderUpdateRequest;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use Illuminate\Support\Facades\Validator;

beforeEach(function () {
    $this->signInClient();
});

/**
 * Build a valid one-line item_group payload, overridable per test.
 *
 * The key names here ARE the contract with the Task 6 blade and with Task 10's
 * persistLine()/persistBreakdowns(): id, item_id, item, description, quantity,
 * unit_cost_display, and breakdowns.* of id, description, qty.
 */
function validItemGroup(array $overrides = []): array
{
    return [array_merge([
        'id' => null,
        'item_id' => 1,
        'item' => 'Steel Rebar 12mm',
        'description' => 'Grade 40 deformed bar',
        'quantity' => 2,
        'unit_cost_display' => '450.75',
        'breakdowns' => [],
    ], $overrides)];
}

/**
 * A request carrying the posted payload, already through prepareForValidation().
 *
 * DEVIATION from the plan, deliberate: the plan's helper built a bare request and
 * validated the RAW $payload against rules(), which skips prepareForValidation().
 * That made the plan's own "accepts a comma formatted unit cost above one
 * thousand" test unsatisfiable -- `numeric` rejects "1,250.00" because
 * is_numeric() is false for a comma, and only the request's own preparation turns
 * it into 1250.0. Every assertion below therefore goes through the same
 * preparation a real POST does. Reflection is the only handle on it:
 * prepareForValidation() is protected.
 */
function makeRequest(array $payload = []): OrderStoreRequest
{
    $request = new OrderStoreRequest;
    $request->setContainer(app())->setRedirector(app('redirect'));
    $request->merge($payload);

    (new ReflectionMethod($request, 'prepareForValidation'))->invoke($request);

    return $request;
}

/**
 * The same preparation, on the update request.
 *
 * Task 5's cases validate against rulesForOrder($order), not rules(), so they
 * need the update class -- and they need the payload prepared, for the same
 * reason the store cases do.
 */
function makeUpdateRequest(array $payload = []): OrderUpdateRequest
{
    $request = new OrderUpdateRequest;
    $request->setContainer(app())->setRedirector(app('redirect'));
    $request->merge($payload);

    (new ReflectionMethod($request, 'prepareForValidation'))->invoke($request);

    return $request;
}

function assertRejects(array $payload, string $key): void
{
    $request = makeRequest($payload);
    $validator = Validator::make($request->all(), $request->rules(), $request->messages());

    expect($validator->fails())->toBeTrue("expected validation to fail on {$key}")
        ->and($validator->errors()->keys())->toContain($key);
}

function assertAccepts(array $payload): void
{
    $request = makeRequest($payload);
    $validator = Validator::make($request->all(), $request->rules(), $request->messages());

    expect($validator->fails())->toBeFalse(
        'expected validation to pass, errors: '.implode(', ', $validator->errors()->keys())
    );
}

test('accepts a well formed single line payload', function () {
    $item = ProductItem::factory()->create();

    assertAccepts(['item_group' => validItemGroup(['item_id' => $item->id])]);
});

test('accepts a comma formatted unit cost above one thousand', function () {
    $item = ProductItem::factory()->create();

    // numeric must be satisfied by a NUMBER here, and it only is because
    // prepareForValidation() stripped the comma before the rules ran.
    assertAccepts(['item_group' => validItemGroup([
        'item_id' => $item->id,
        'unit_cost_display' => '1,250.00',
    ])]);
});

test('rejects a non numeric unit cost', function () {
    $item = ProductItem::factory()->create();

    assertRejects(['item_group' => validItemGroup([
        'item_id' => $item->id,
        'unit_cost_display' => 'abc',
    ])], 'item_group.0.unit_cost_display');
});

test('rejects a zero unit cost because a free line is not a real order', function () {
    $item = ProductItem::factory()->create();

    // This is the case that dies without the numeric rule: Laravel compares
    // mb_strlen('0') = 1 against 0.01, and 1 >= 0.01.
    assertRejects(['item_group' => validItemGroup([
        'item_id' => $item->id,
        'unit_cost_display' => '0',
    ])], 'item_group.0.unit_cost_display');
});

test('rejects a zero quantity', function () {
    $item = ProductItem::factory()->create();

    assertRejects(['item_group' => validItemGroup([
        'item_id' => $item->id,
        'quantity' => 0,
    ])], 'item_group.0.quantity');
});

test('rejects a blank description', function () {
    $item = ProductItem::factory()->create();

    assertRejects(['item_group' => validItemGroup([
        'item_id' => $item->id,
        'description' => '',
    ])], 'item_group.0.description');
});

test('rejects an item_id from another organization', function () {
    $foreign = ProductItem::factory()->forOrganization(9999)->create();

    assertRejects(['item_group' => validItemGroup(['item_id' => $foreign->id])],
        'item_group.0.item_id');
});

test('rejects an empty item_group', function () {
    assertRejects(['item_group' => []], 'item_group');
});

test('rejects a breakdown quantity greater than the line quantity', function () {
    $item = ProductItem::factory()->create();

    assertRejects(['item_group' => validItemGroup([
        'item_id' => $item->id,
        'quantity' => 2,
        'breakdowns' => [['id' => null, 'description' => 'chunk one', 'qty' => 5]],
    ])], 'item_group.0.breakdowns');
});

test('accepts breakdown quantities that exceed the line quantity', function () {
    $item = ProductItem::factory()->create();

    // Removed by decision: a breakdown records how a line was actually executed,
    // so logging 7 hours against an ordered 5 is a real thing to record rather
    // than a typo to block. This test exists so that removal is explicit -- if a
    // sum guard is reintroduced, this is the case that catches it.
    assertAccepts(['item_group' => validItemGroup([
        'item_id' => $item->id,
        'quantity' => 5,
        'breakdowns' => [
            ['id' => null, 'description' => 'day one', 'qty' => 4],
            ['id' => null, 'description' => 'day two, ran long', 'qty' => 3],
        ],
    ])]);
});

test('accepts a decimal breakdown split whose quantities need not sum to the line', function () {
    $item = ProductItem::factory()->create();

    // 0.1 + 0.2 is 0.30000000000000004 as a double. The sum guard that compared
    // against that called this legitimate split over-allocation and blocked it.
    // The guard has been removed, so this row is now accepted unconditionally --
    // which is the point: breakdown quantities are no longer summed against the
    // line quantity at all.
    assertAccepts(['item_group' => validItemGroup([
        'item_id' => $item->id,
        'quantity' => 0.3,
        'breakdowns' => [
            ['id' => null, 'description' => 'first tenth', 'qty' => '0.1'],
            ['id' => null, 'description' => 'second tenth', 'qty' => '0.2'],
        ],
    ])]);
});

test('the store request requires no order context so it serves both modules', function () {
    $rules = makeRequest()->rules();

    expect($rules)->toHaveKey('item_group')
        ->and($rules)->not->toHaveKey('item_group.*.id');
});

// ---------------------------------------------------------------- update cases

test('rejects a line id belonging to a different order', function () {
    $mine = SalesOrder::factory()->create(['category' => 'sales']);
    $theirs = SalesOrder::factory()->create(['category' => 'sales']);

    SalesOrderItem::factory()->create(['sales_order_id' => $mine->id]);
    $theirLine = SalesOrderItem::factory()->create(['sales_order_id' => $theirs->id]);

    $item = ProductItem::factory()->create();

    // The payload has to be here. This test used to build a bare request and
    // validate an EMPTY array, so the only error it could ever produce was
    // `item_group` (required) and the assertion on `item_group.0.id` below was
    // unreachable. Everything is valid except the line id, which points at the
    // other order's line, so the ownership rule is the only thing that can fail.
    $request = makeUpdateRequest([
        'item_group' => validItemGroup(['id' => $theirLine->id, 'item_id' => $item->id]),
    ]);
    $rules = $request->rulesForOrder($mine);

    // The premise, asserted rather than assumed: the foreign id really is in the
    // request being validated, and the ownership rule really is in the rule set it
    // is validated against. Without these two the assertion below could pass or
    // fail for a reason that has nothing to do with re-parenting.
    expect($request->input('item_group.0.id'))->toEqual($theirLine->id)
        ->and($rules)->toHaveKey('item_group.*.id')
        ->and($rules['item_group.*.id'])->toContain('nullable', 'integer');

    $validator = Validator::make($request->all(), $rules, $request->messages());

    // Submitting THEIR line id against MY order must be rejected outright. The
    // legacy save path used this id as the updateOrCreate key, so accepting it
    // re-parents the line onto this order.
    expect($validator->fails())->toBeTrue('a foreign line id must be rejected')
        ->and($validator->errors()->keys())->toContain('item_group.0.id')
        ->and($validator->errors()->first('item_group.0.id'))
        ->toBe('One of the items no longer belongs to this order. Reload the page and try again.');
});

test('accepts a line id belonging to the order being written', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);
    $line = SalesOrderItem::factory()->create(['sales_order_id' => $order->id]);

    $item = ProductItem::factory()->create();

    $request = makeUpdateRequest([
        'item_group' => validItemGroup(['id' => $line->id, 'item_id' => $item->id]),
    ]);
    $validator = Validator::make($request->all(), $request->rulesForOrder($order), $request->messages());

    expect($validator->fails())->toBeFalse('errors: '.implode(', ', $validator->errors()->keys()));
});

test('accepts a null line id for a newly added row', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);
    $item = ProductItem::factory()->create();

    $request = makeUpdateRequest(['item_group' => validItemGroup(['id' => null, 'item_id' => $item->id])]);
    $validator = Validator::make($request->all(), $request->rulesForOrder($order), $request->messages());

    expect($validator->fails())->toBeFalse('errors: '.implode(', ', $validator->errors()->keys()));
});

test('rejects a breakdown id belonging to a different line', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);
    $myLine = SalesOrderItem::factory()->create(['sales_order_id' => $order->id]);

    $otherOrder = SalesOrder::factory()->create(['category' => 'sales']);
    $theirLine = SalesOrderItem::factory()->create(['sales_order_id' => $otherOrder->id]);
    $theirBreakdown = $theirLine->itemBreakdowns()->create(['description' => 'not yours', 'qty' => '1']);

    $item = ProductItem::factory()->create();

    $request = makeUpdateRequest([
        'item_group' => validItemGroup([
            'id' => $myLine->id,
            'item_id' => $item->id,
            'quantity' => 5,
            'breakdowns' => [['id' => $theirBreakdown->id, 'description' => 'stolen', 'qty' => 1]],
        ]),
    ]);
    $validator = Validator::make($request->all(), $request->rulesForOrder($order), $request->messages());

    expect($validator->fails())->toBeTrue('a foreign breakdown id must be rejected')
        ->and($validator->errors()->keys())->toContain('item_group.0.breakdowns.0.id');
});

test('accepts a breakdown id belonging to the same line', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);
    $line = SalesOrderItem::factory()->create(['sales_order_id' => $order->id]);
    $breakdown = $line->itemBreakdowns()->create(['description' => 'mine', 'qty' => '2']);

    $item = ProductItem::factory()->create();

    $request = makeUpdateRequest([
        'item_group' => validItemGroup([
            'id' => $line->id,
            'item_id' => $item->id,
            'quantity' => 5,
            'breakdowns' => [['id' => $breakdown->id, 'description' => 'mine', 'qty' => 2]],
        ]),
    ]);
    $validator = Validator::make($request->all(), $request->rulesForOrder($order), $request->messages());

    expect($validator->fails())->toBeFalse('errors: '.implode(', ', $validator->errors()->keys()));
});

test('a breakdown id on a new line is rejected, because a new line owns none', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);
    $line = SalesOrderItem::factory()->create(['sales_order_id' => $order->id]);
    $breakdown = $line->itemBreakdowns()->create(['description' => 'on the saved line', 'qty' => '1']);

    $item = ProductItem::factory()->create();

    // Same order, same breakdown id, but posted on a row that is being created.
    // The grouping is per line, not per order, so this must still be rejected.
    $request = makeUpdateRequest([
        'item_group' => validItemGroup([
            'id' => null,
            'item_id' => $item->id,
            'quantity' => 2,
            'breakdowns' => [['id' => $breakdown->id, 'description' => 'spliced', 'qty' => 1]],
        ]),
    ]);
    $validator = Validator::make($request->all(), $request->rulesForOrder($order), $request->messages());

    expect($validator->fails())->toBeTrue('a breakdown id on a new line must be rejected')
        ->and($validator->errors()->keys())->toContain('item_group.0.breakdowns.0.id');
});

test('the update rules still carry the store rules and the org scope', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);
    SalesOrderItem::factory()->create(['sales_order_id' => $order->id]);

    $request = makeUpdateRequest();
    $rules = $request->rulesForOrder($order);

    expect($rules)->toHaveKeys([
        'item_group',
        'item_group.*.item_id',
        'item_group.*.breakdowns',
        // The two ownership rules the store request does not have.
        'item_group.*.id',
        'item_group.*.breakdowns.*.id',
    ])
        ->and((string) $rules['item_group.*.item_id'][2])
        ->toContain('organization_id')
        ->and($request->messages())->toHaveKey('item_group.*.id.in');
});
