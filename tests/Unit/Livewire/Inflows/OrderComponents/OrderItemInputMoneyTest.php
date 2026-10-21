<?php

use App\Livewire\Inflows\OrderComponents\OrderItemInput;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\ProductItemBreakdown;
use App\Models\Inflows\ServiceItem;
use App\Models\Inflows\ServiceItemBreakdown;
use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Mechanisms\DataStore;

/*
|--------------------------------------------------------------------------
| Pure-logic gate for OrderItemInput
|--------------------------------------------------------------------------
|
| tests/Feature/ cannot run in this repository (a Feature test dies at
| tests/TestCase.php:19 on the sqlite connection, and 18 models hardcode
| protected $connection = 'mysql2'), so the Livewire test in
| tests/Feature/Livewire/Inflows/OrderComponents/OrderItemInputTest.php never
| executes. This file is the substitute gate: it instantiates the component
| class directly, with no application boot and no database, and covers the parts
| of the component that are pure PHP state transitions.
|
| Deliberately NOT covered here, because each one needs a booted app or a
| database and would only be a silent no-op:
|
|   mount()            itemOptionsQuery() and loadOrderRows() both hit the DB.
|   selectItem()       organizationWide()->findOrFail() hits the DB. Its field
|                      mapping is covered through rowFieldsFromCatalogItem(),
|                      which is the whole of it apart from the query.
|   masterListUrl()    userside() -> auser() -> auth().
|   validateForm()     validator() and $this->dispatch().
|   render()           needs the Task 6 view, which does not exist yet.
|
| Anything dropped from tests/Unit is NOT moved to tests/Feature: the brief's
| Feature test already carries those cases.
|
*/

$previousContainer = null;

beforeEach(function () use (&$previousContainer) {
    $previousContainer = Container::getInstance();

    // resetValidation() and dispatch() both write through Livewire's DataStore,
    // which is reached as app(Livewire\Mechanisms\DataStore::class). It MUST be a
    // singleton: store() resolves a fresh instance per call and the store lives in
    // a WeakMap, so a non-shared binding would silently drop every write.
    $container = new Container;
    $container->singleton(DataStore::class);

    Container::setInstance($container);
});

afterEach(function () use (&$previousContainer) {
    Container::setInstance($previousContainer);
});

/**
 * A component with one blank row, without calling mount() (which needs a DB).
 */
function itemInput(string $type = 'sales'): OrderItemInput
{
    $component = new OrderItemInput;
    $component->type = $type;
    $component->addRow();

    return $component;
}

/**
 * The child key Task 6's blade must build for each row's TaskSelect.
 *
 * Duplicated here on purpose: it is the contract between this class's
 * $pickerEpoch and the view's wire:key. If the blade picks a different shape the
 * epoch stops protecting anything, and the failure is silent data corruption
 * rather than a test failure.
 */
function pickerKey(int $index, int $epoch): string
{
    return "order-item-{$index}-{$epoch}";
}

/**
 * An unsaved catalog item of the given type, with its breakdowns relation
 * already loaded.
 *
 * No database and no application: the model is instantiated and filled in memory,
 * and setRelation() pre-loads the relation so nothing lazy-loads mid-test. Values
 * are given as STRINGS where the columns are decimal, because neither catalog
 * model declares $casts and that is exactly what Eloquent hands back.
 *
 * @param  array<string, mixed>  $attributes
 * @param  array<int, array<string, mixed>>  $breakdowns
 */
function catalogItem(string $type, array $attributes = [], array $breakdowns = []): Model
{
    [$model, $breakdown] = match ($type) {
        'service' => [ServiceItem::class, ServiceItemBreakdown::class],
        default => [ProductItem::class, ProductItemBreakdown::class],
    };

    $item = (new $model)->forceFill(array_merge([
        'id' => 7,
        'name' => 'Steel Rebar 12mm',
        'description' => 'Grade 40 deformed bar',
        'duration' => '2.50',
        'amount' => '450.75',
    ], $attributes));

    $item->setRelation('breakdowns', collect($breakdowns)->map(
        fn (array $row) => (new $breakdown)->forceFill($row)
    ));

    return $item;
}

/**
 * Every picker key currently in use, keyed by the row index that owns it.
 *
 * Read BEFORE and AFTER an index shifting operation: any key that appears in both
 * snapshots belongs to a row whose child component was reused across the shift.
 */
function pickerKeys(OrderItemInput $component): array
{
    $keys = [];

    foreach (array_keys($component->items) as $index) {
        $keys[$index] = pickerKey($index, $component->pickerEpoch);
    }

    return $keys;
}

/**
 * True when every value in $needles appears in $haystack, in the same order.
 *
 * Strict comparison, so a null id (a blank added row) is only ever matched by
 * another null.
 */
function containsInOrder(array $haystack, array $needles): bool
{
    $remaining = $haystack;

    foreach ($needles as $value) {
        $position = array_search($value, $remaining, true);

        if ($position === false) {
            return false;
        }

        unset($remaining[$position]);
    }

    return true;
}

// ------------------------------------------------------------------- money

test('parseMoney turns a display string into a rounded float', function () {
    $component = itemInput();

    expect($component->parseMoney(null))->toBe(0.0)
        ->and($component->parseMoney(''))->toBe(0.0)
        ->and($component->parseMoney('0'))->toBe(0.0)
        ->and($component->parseMoney('12.50'))->toBe(12.5)
        ->and($component->parseMoney('1,250.00'))->toBe(1250.0)
        ->and($component->parseMoney('1,234,567.891'))->toBe(1234567.89)
        ->and($component->parseMoney('.5'))->toBe(0.5)
        // A negative parses, it is not clamped here; min:0.01 in rules() is what
        // rejects it. Clamping in parseMoney would hide a typed minus sign.
        ->and($component->parseMoney('-50'))->toBe(-50.0)
        // Non-numeric degrades to zero. It is deliberately NOT an exception:
        // rules() reports numeric on the text the user actually typed, because
        // calculateTotals() never rewrites unit_cost_display.
        ->and($component->parseMoney('abc'))->toBe(0.0);
});

test('formatMoney renders two decimals with thousands separators', function () {
    $component = itemInput();

    expect($component->formatMoney(0.0))->toBe('0.00')
        ->and($component->formatMoney(0.5))->toBe('0.50')
        ->and($component->formatMoney(12.5))->toBe('12.50')
        ->and($component->formatMoney(1250.0))->toBe('1,250.00')
        ->and($component->formatMoney(1234567.891))->toBe('1,234,567.89')
        ->and($component->formatMoney(-12.5))->toBe('-12.50');
});

test('formatMoney and parseMoney round trip', function () {
    $component = itemInput();

    foreach ([0.01, 0.99, 12.5, 999.99, 1250.0, 1234567.89] as $amount) {
        expect($component->parseMoney($component->formatMoney($amount)))->toBe($amount);
    }
});

// ------------------------------------------------------------ calculateTotals

test('a blank row keeps an empty display string', function () {
    // The brief's own Feature test asserts this exact shape, and it is only
    // reachable if calculateTotals() does not stamp "0.00" into an untouched row.
    expect(itemInput()->items)->toBe([[
        'id' => null,
        'item_id' => null,
        'item' => '',
        'description' => '',
        'quantity' => 1,
        'unit_cost_display' => '',
        'unit_cost' => 0.0,
        'subtotal' => 0.0,
        'breakdowns' => [],
    ]]);
});

test('calculateTotals parses a comma formatted display string into unit_cost', function () {
    $component = itemInput();
    $component->items[0]['unit_cost_display'] = '1,250.00';

    $component->calculateTotals();

    expect($component->items[0]['unit_cost'])->toBe(1250.0)
        ->and($component->items[0]['unit_cost_display'])->toBe('1,250.00')
        ->and($component->items[0]['subtotal'])->toBe(1250.0)
        ->and($component->total)->toBe(1250.0);
});

test('calculateTotals keeps a fractional quantity intact', function () {
    // duration is decimal(8,2), so a 2.5 hour line is legitimate. The old
    // OrderComponent truncated with intval() and halved it.
    $component = itemInput();
    $component->items[0]['quantity'] = 2.5;
    $component->items[0]['unit_cost_display'] = '100.00';

    $component->calculateTotals();

    expect($component->items[0]['subtotal'])->toBe(250.0)
        ->and($component->total)->toBe(250.0);
});

test('calculateTotals sums every row and rounds the total to two decimals', function () {
    $component = itemInput();
    $component->addRow();
    $component->addRow();

    $component->items[0]['quantity'] = 3;
    $component->items[0]['unit_cost_display'] = '12.50';
    $component->items[1]['quantity'] = 2;
    $component->items[1]['unit_cost_display'] = '10.00';
    // 0.1 + 0.2 style drift: three unrounded subtotals would print 0.30000000000000004.
    $component->items[2]['quantity'] = 1;
    $component->items[2]['unit_cost_display'] = '0.10';

    $component->calculateTotals();

    expect($component->items[0]['subtotal'])->toBe(37.5)
        ->and($component->items[1]['subtotal'])->toBe(20.0)
        ->and($component->items[2]['subtotal'])->toBe(0.1)
        ->and($component->total)->toBe(57.6);
});

test('calculateTotals never rewrites the text the user typed', function () {
    $component = itemInput();
    $component->items[0]['unit_cost_display'] = '1,';

    $component->calculateTotals();

    expect($component->items[0]['unit_cost_display'])->toBe('1,')
        ->and($component->items[0]['unit_cost'])->toBe(1.0);

    $component->items[0]['unit_cost_display'] = 'abc';

    $component->calculateTotals();

    expect($component->items[0]['unit_cost_display'])->toBe('abc')
        ->and($component->items[0]['unit_cost'])->toBe(0.0)
        ->and($component->items[0]['subtotal'])->toBe(0.0)
        ->and($component->total)->toBe(0.0);
});

test('calculateTotals tolerates a row with no quantity or no display key', function () {
    $component = itemInput();
    $component->items[0] = ['item' => 'half filled row'];

    $component->calculateTotals();

    expect($component->items[0]['unit_cost'])->toBe(0.0)
        ->and($component->items[0]['subtotal'])->toBe(0.0)
        ->and($component->total)->toBe(0.0);
});

test('updatedItems recalculates the derived columns', function () {
    $component = itemInput();
    $component->items[0]['unit_cost_display'] = '99.99';
    $component->items[0]['quantity'] = 4;

    $component->updatedItems();

    expect($component->items[0]['unit_cost'])->toBe(99.99)
        ->and($component->items[0]['subtotal'])->toBe(399.96)
        ->and($component->total)->toBe(399.96);
});

// -------------------------------------------------------------- row lifecycle

test('addRow appends a blank row, keeps indices contiguous and bumps the epoch', function () {
    $component = new OrderItemInput;
    expect($component->pickerEpoch)->toBe(0);

    $component->addRow();
    $component->addRow();
    $component->addRow();

    expect($component->items)->toHaveCount(3)
        ->and(array_keys($component->items))->toBe([0, 1, 2])
        ->and($component->pickerEpoch)->toBe(3)
        ->and($component->items[2])->toBe([
            'id' => null,
            'item_id' => null,
            'item' => '',
            'description' => '',
            'quantity' => 1,
            'unit_cost_display' => '',
            'unit_cost' => 0.0,
            'subtotal' => 0.0,
            'breakdowns' => [],
        ]);
});

test('removeRow re-indexes, preserves the survivor and bumps the epoch', function () {
    $component = itemInput();
    $component->addRow();
    $component->addRow();

    $component->items[0]['item'] = 'first';
    $component->items[0]['item_id'] = 10;
    $component->items[0]['unit_cost_display'] = '100.00';
    $component->items[1]['item'] = 'second';
    $component->items[2]['item'] = 'third';
    $component->calculateTotals();

    $before = $component->pickerEpoch;
    $survivorKeyBefore = pickerKey(2, $before);

    $component->removeRow(0);

    expect($component->items)->toHaveCount(2)
        // Contiguous indices are required: a sparse array breaks the picker key.
        ->and(array_keys($component->items))->toBe([0, 1])
        ->and($component->items[0]['item'])->toBe('second')
        ->and($component->items[1]['item'])->toBe('third')
        ->and($component->pickerEpoch)->toBe($before + 1)
        // THE correctness assertion. The third row slid into index 1, so its key
        // must no longer be the one it had at index 2 -- otherwise Livewire hands
        // it the deleted row's TaskSelect instance, mount() never re-runs, and the
        // widget shows the removed item while item_id holds the survivor's.
        ->and(pickerKey(1, $component->pickerEpoch))->not->toBe($survivorKeyBefore);
});

test('removeRow on a middle row leaves a surviving row with a fresh key', function () {
    $component = itemInput();
    $component->addRow();
    $component->addRow();
    $component->items[0]['item'] = 'keep me at zero';
    $component->items[2]['item'] = 'keep me at one';
    $before = $component->pickerEpoch;

    $keyOfIndexOneBefore = pickerKey(1, $before);

    $component->removeRow(1);

    // The row at index 0 did not move, so it keeps its data. The row that was at
    // index 2 is now at index 1 and must not inherit the deleted row's child.
    expect($component->items[0]['item'])->toBe('keep me at zero')
        ->and($component->items[1]['item'])->toBe('keep me at one')
        ->and(array_keys($component->items))->toBe([0, 1])
        ->and($component->pickerEpoch)->toBe($before + 1)
        ->and(pickerKey(0, $component->pickerEpoch))->not->toBe(pickerKey(0, $before))
        ->and(pickerKey(1, $component->pickerEpoch))->not->toBe($keyOfIndexOneBefore);
});

test('no index shifting operation lets a surviving row reuse a picker key', function () {
    // Replaces a test that ended with a single row, where array_unique() on one
    // element always returns that element and nothing could fail. This one runs
    // the invariant after EVERY shift, with three rows in play, and compares the
    // full key set before and after each step.
    $component = itemInput();

    // Give every row a distinguishable identity, so a shift that drops or shuffles
    // the wrong row is visible and not merely a change in array shape.
    foreach ([['alpha', 100], ['bravo', 200], ['charlie', 300], ['delta', 400]] as $index => [$name, $id]) {
        if (! array_key_exists($index, $component->items)) {
            $component->addRow();
        }

        $component->items[$index]['item'] = $name;
        $component->items[$index]['item_id'] = $id;
    }

    $steps = [
        // A middle row goes: the two rows after it slide up one index each.
        'removing the middle row' => [fn () => $component->removeRow(1), 3],
        // Appended: nothing existing moves, but the new row still needs a key that
        // is not already on the page.
        'appending a row' => [fn () => $component->addRow(), 4],
        // The first row goes: every survivor slides up one index.
        'removing the first row' => [fn () => $component->removeRow(0), 3],
        'appending another row' => [fn () => $component->addRow(), 4],
    ];

    // A blank added row has no item_id yet, so identity is asserted over the
    // named rows only. Losing a blank one is caught by the row count below.
    $namedIds = fn (array $ids) => array_values(array_filter($ids, fn ($id) => $id !== null));

    foreach ($steps as $description => [$operate, $expectedRows]) {
        $keysBefore = pickerKeys($component);
        $namedIdsBefore = $namedIds(array_column($component->items, 'item_id'));
        $epochBefore = $component->pickerEpoch;

        $operate();

        $keysAfter = pickerKeys($component);
        $namedIdsAfter = $namedIds(array_column($component->items, 'item_id'));

        // Exactly one row was added or taken, and the indices stayed contiguous.
        // removeRow() skipping array_values() would leave a sparse array here, and
        // the blade would then build a key from an index holding no row at all.
        expect($component->items)->toHaveCount($expectedRows, "row count after {$description}")
            ->and(array_keys($component->items))->toBe(
                range(0, $expectedRows - 1),
                "indices stayed contiguous after {$description}"
            );

        // The named rows after a shift are an order-preserving SUBSET of the ones before
        // it: a removal drops exactly one identity and every survivor keeps its
        // place relative to the others, while an append adds a row that has no
        // identity yet. A shift that reorders rows, renumbers them or merges two
        // into one fails here. This is the 'the user sees one item and the server
        // persists another' half of the failure mode.
        expect(containsInOrder($namedIdsBefore, $namedIdsAfter))
            ->toBeTrue("no row lost or reordered its item_id after {$description}");

        // THE correctness assertion. No key that was in use before an index shift
        // may be in use after it: a row that slides into a freed index must not
        // inherit that index's TaskSelect instance, whose mount()-time
        // 'preselected' snapshot never re-runs. If pickerEpoch stopped advancing
        // the two key sets are identical and this fails.
        expect(array_values(array_intersect($keysAfter, $keysBefore)))
            ->toBe([], "no surviving picker key was reused after {$description}")
            ->and($component->pickerEpoch)->toBeGreaterThan($epochBefore);

        // And the keys in use are distinct among themselves.
        expect(array_values(array_unique($keysAfter)))
            ->toBe(array_values($keysAfter), "keys stayed distinct after {$description}");
    }
});

test('removeRow recalculates the total for the surviving rows', function () {
    $component = itemInput();
    $component->addRow();

    $component->items[0]['unit_cost_display'] = '10.00';
    $component->items[1]['unit_cost_display'] = '32.50';
    $component->calculateTotals();
    expect($component->total)->toBe(42.5);

    $component->removeRow(0);

    expect($component->items)->toHaveCount(1)
        ->and($component->items[0]['unit_cost'])->toBe(32.5)
        ->and($component->total)->toBe(32.5);
});

test('removeRow ignores an out of range index and leaves the epoch alone', function () {
    $component = itemInput();
    $component->items[0]['item'] = 'untouched';
    $before = $component->pickerEpoch;

    $component->removeRow(99);
    $component->removeRow(-1);

    expect($component->items)->toHaveCount(1)
        ->and($component->items[0]['item'])->toBe('untouched')
        ->and($component->pickerEpoch)->toBe($before);
});

test('removing the last row leaves no rows, which rules() then rejects', function () {
    $component = itemInput();

    $component->removeRow(0);

    expect($component->items)->toBe([])
        ->and($component->total)->toBe(0.0)
        ->and($component->rules()['items'])->toContain('min:1');
});

test('the removeOrderRow event handler delegates to removeRow', function () {
    // The blade dispatches removeOrderRow; the listener receives the index as a
    // named event parameter, which arrives as a string from JSON.
    $component = itemInput();
    $component->addRow();
    $component->items[1]['item'] = 'second row';
    $before = $component->pickerEpoch;

    $component->removeOrderRow('0');

    expect($component->items)->toHaveCount(1)
        ->and($component->items[0]['item'])->toBe('second row')
        ->and($component->pickerEpoch)->toBe($before + 1);
});

// ------------------------------------------------------------------ breakdowns

test('breakdown rows are appended with the canonical shape', function () {
    $component = itemInput();

    $component->addBreakRow(0);
    $component->addBreakRow(0);

    expect($component->items[0]['breakdowns'])->toBe([
        ['id' => null, 'description' => '', 'qty' => null],
        ['id' => null, 'description' => '', 'qty' => null],
    ]);
});

test('removeBreakRow re-indexes breakdowns and keeps the survivor', function () {
    $component = itemInput();
    $component->addBreakRow(0);
    $component->addBreakRow(0);
    $component->addBreakRow(0);
    $component->items[0]['breakdowns'][1]['description'] = 'keep me';
    $component->items[0]['breakdowns'][1]['qty'] = 2;

    $component->removeBreakRow(0, 0);

    expect($component->items[0]['breakdowns'])->toHaveCount(2)
        ->and(array_keys($component->items[0]['breakdowns']))->toBe([0, 1])
        ->and($component->items[0]['breakdowns'][0]['description'])->toBe('keep me')
        ->and($component->items[0]['breakdowns'][0]['qty'])->toBe(2);
});

test('breakdown edits do not disturb the parent row or the total', function () {
    $component = itemInput();
    $component->items[0]['unit_cost_display'] = '80.00';
    $component->items[0]['quantity'] = 3;
    $component->calculateTotals();
    $before = $component->pickerEpoch;

    $component->addBreakRow(0);
    $component->addBreakRow(0);
    $component->items[0]['breakdowns'][1]['description'] = 'Phase one';
    $component->removeBreakRow(0, 0);

    expect($component->items[0]['item'])->toBe('')
        ->and($component->items[0]['quantity'])->toBe(3)
        ->and($component->items[0]['unit_cost'])->toBe(80.0)
        ->and($component->items[0]['subtotal'])->toBe(240.0)
        ->and($component->total)->toBe(240.0)
        ->and($component->items[0]['breakdowns'])->toHaveCount(1)
        ->and($component->items[0]['breakdowns'][0]['description'])->toBe('Phase one');
});

test('breakdown operations do not move the picker epoch', function () {
    // They shift BREAKDOWN indices, not item row indices, so no TaskSelect key
    // changes: bumping the epoch here would remount every picker on the page for
    // nothing. A breakdown is a wire:model input with no mount()-time snapshot.
    $component = itemInput();
    $component->addRow();
    $before = $component->pickerEpoch;

    $component->addBreakRow(0);
    $component->addBreakRow(1);
    $component->removeBreakRow(0, 0);

    expect($component->pickerEpoch)->toBe($before)
        ->and(array_keys($component->items))->toBe([0, 1]);
});

test('breakdown operations ignore out of range indices', function () {
    $component = itemInput();
    $component->addBreakRow(0);
    $before = $component->pickerEpoch;

    $component->addBreakRow(7);
    $component->addBreakRow(-1);
    $component->removeBreakRow(7, 0);
    $component->removeBreakRow(0, 7);
    $component->removeBreakRow(0, -1);

    expect($component->items[0]['breakdowns'])->toHaveCount(1)
        ->and($component->pickerEpoch)->toBe($before)
        ->and($component->items)->toHaveCount(1);
});

// ------------------------------------------------------------------- catalog

test('catalog facts are read through OrderCatalog, never branched on here', function () {
    expect(itemInput('sales')->itemModel())->toBe(ProductItem::class)
        ->and(itemInput('sales')->masterListLabel())->toBe('Product Items')
        ->and(itemInput('sales')->catalogPermission())->toBe('list product-items')
        ->and(itemInput('service')->itemModel())->toBe(ServiceItem::class)
        ->and(itemInput('service')->masterListLabel())->toBe('Service Items')
        ->and(itemInput('service')->catalogPermission())->toBe('list service-items');
});

test('row lifecycle behaves identically for both catalog types', function () {
    // Nothing in the row state machine may branch on product vs service, or the
    // two modules drift apart again -- which is the whole point of OrderCatalog.
    $sales = itemInput('sales');
    $service = itemInput('service');

    $sales->addRow();
    $service->addRow();
    $sales->items[1]['unit_cost_display'] = '1,000.00';
    $service->items[1]['unit_cost_display'] = '1,000.00';
    $sales->removeRow(0);
    $service->removeRow(0);

    expect($sales->items)->toBe($service->items)
        ->and($sales->pickerEpoch)->toBe($service->pickerEpoch)
        ->and($sales->total)->toBe($service->total);
});

// ------------------------------------------------- catalog row mapping (I2)

// selectItem() itself is unreachable without a database: its guard is fine but
// its body calls organizationWide()->findOrFail(). Everything that method does
// apart from that one query now lives in rowFieldsFromCatalogItem(), which is
// pure -- so the product-vs-service guarantee for the ONE method that reads a
// catalog record is assertable here instead of only in the Feature test that
// cannot run.

test('a catalog item fills every field the particulars row needs', function () {
    $component = itemInput();

    expect($component->rowFieldsFromCatalogItem(
        catalogItem('sales', [], [['description' => 'Cut and fix', 'qty' => '2']])
    ))->toBe([
        'item_id' => 7,
        'item' => 'Steel Rebar 12mm',
        'description' => 'Grade 40 deformed bar',
        // duration is decimal(8,2) and neither catalog model declares $casts, so
        // the value that arrives is the STRING "2.50". The row must get 2.5: a
        // string quantity reaches the wire, fails a strict comparison against the
        // float the Feature test asserts, and posts a string into a decimal
        // column. This is also what keeps a 2.5 hour line from being halved by
        // the old OrderComponent's intval().
        'quantity' => 2.5,
        'unit_cost_display' => '450.75',
        'breakdowns' => [
            ['id' => null, 'description' => 'Cut and fix', 'qty' => '2'],
        ],
    ]);
});

test('both catalog types fill a row identically', function () {
    // THE product-vs-service guarantee for the method that reads a catalog row.
    // product_items and service_items share a byte-for-byte identical schema, so
    // the mapping must not be able to tell them apart; only which model
    // OrderCatalog hands to it may differ.
    $attributes = [
        'id' => 42,
        'name' => 'Site Supervision',
        'description' => 'Weekly supervision',
        'duration' => '3.00',
        'amount' => '1200.50',
    ];
    $breakdowns = [
        ['description' => 'Week one', 'qty' => '1.00'],
        ['description' => 'Week two', 'qty' => '2.00'],
    ];

    $sales = itemInput('sales');
    $service = itemInput('service');

    expect($sales->rowFieldsFromCatalogItem(catalogItem('sales', $attributes, $breakdowns)))
        ->toBe($service->rowFieldsFromCatalogItem(catalogItem('service', $attributes, $breakdowns)))
        // The one difference that IS allowed, and it is the only one: which model
        // a pick queries.
        ->and($sales->itemModel())->toBe(ProductItem::class)
        ->and($service->itemModel())->toBe(ServiceItem::class);
});

test('the catalog mapping accepts either catalog class', function () {
    // Pins the union in the signature. Narrowing it to one model would still pass
    // every test above, and would be the first step towards a product/service fork.
    $parameter = (new ReflectionMethod(OrderItemInput::class, 'rowFieldsFromCatalogItem'))
        ->getParameters()[0];

    expect((string) $parameter->getType())
        ->toBe(ProductItem::class.'|'.ServiceItem::class);
});

test('a catalog item with no optional values falls back instead of writing null', function () {
    $component = itemInput();

    $fields = $component->rowFieldsFromCatalogItem(
        catalogItem('service', ['description' => null, 'duration' => null, 'amount' => null])
    );

    expect($fields['description'])->toBe('')
        // A null duration is a catalog row with no time booked against it; the row
        // gets quantity 1 rather than 0, which rules()'s min:0.01 would reject.
        ->and($fields['quantity'])->toBe(1.0)
        ->and($fields['unit_cost_display'])->toBe('0.00')
        ->and($fields['breakdowns'])->toBe([]);
});

test('merging the catalog fields keeps the canonical row shape and the persisted id', function () {
    // This is exactly what selectItem() does with the mapping, minus the query.
    // It merges rather than replaces the row because 'id' identifies the persisted
    // sales_order_items line, not the catalog item: re-picking an item on an
    // existing order must not orphan it. And because every merged key already
    // exists on a blank row, the canonical key order is preserved.
    $component = itemInput();
    $component->items[0]['id'] = 991;
    $component->items[0]['item'] = 'stale name';
    $canonicalKeys = array_keys(itemInput()->items[0]);

    $component->items[0] = array_merge(
        $component->items[0],
        $component->rowFieldsFromCatalogItem(
            catalogItem('sales', [], [['description' => 'Cut and fix', 'qty' => '2']])
        )
    );
    $component->calculateTotals();

    expect(array_keys($component->items[0]))->toBe($canonicalKeys)
        ->and($component->items[0]['id'])->toBe(991)
        ->and($component->items[0]['item_id'])->toBe(7)
        ->and($component->items[0]['item'])->toBe('Steel Rebar 12mm')
        ->and($component->items[0]['quantity'])->toBe(2.5)
        ->and($component->items[0]['unit_cost_display'])->toBe('450.75')
        ->and($component->items[0]['unit_cost'])->toBe(450.75)
        // round(2.5 * 450.75, 2) -- the fraction survives into the money.
        ->and($component->items[0]['subtotal'])->toBe(1126.88)
        ->and($component->total)->toBe(1126.88)
        ->and($component->items[0]['breakdowns'])->toBe([
            ['id' => null, 'description' => 'Cut and fix', 'qty' => '2'],
        ]);
});

test('a seeded breakdown never carries the catalog item breakdown id', function () {
    // The seeded row is a NEW sales_order_item_breakdowns row, so its id is null.
    // Copying the catalog item's own breakdown id across would post a primary key
    // from another table into this one.
    $component = itemInput();

    $fields = $component->rowFieldsFromCatalogItem(catalogItem('service', [
        'id' => 42,
    ], [
        ['description' => null, 'qty' => null],
        ['description' => 'Haulage', 'qty' => '1.50'],
    ]));

    expect($fields['breakdowns'])->toBe([
        ['id' => null, 'description' => '', 'qty' => null],
        ['id' => null, 'description' => 'Haulage', 'qty' => '1.50'],
    ]);
});

test('selectItem ignores an out of range index without querying', function () {
    // The guard returns before organizationWide()->findOrFail(), so this one runs
    // with no database at all: an out of range index must leave the row, the
    // derived money and the epoch untouched.
    $component = itemInput();
    $component->items[0]['item'] = 'untouched';
    $component->items[0]['unit_cost_display'] = '10.00';
    $component->calculateTotals();
    $epochBefore = $component->pickerEpoch;

    $component->selectItem(7, 1);
    $component->selectItem(-1, 1);

    expect($component->items)->toHaveCount(1)
        ->and($component->items[0]['item'])->toBe('untouched')
        ->and($component->items[0]['item_id'])->toBeNull()
        ->and($component->items[0]['subtotal'])->toBe(10.0)
        ->and($component->pickerEpoch)->toBe($epochBefore)
        ->and($component->total)->toBe(10.0);
});

// ----------------------------------------------------------------- validation

test('numeric precedes min and max in the rules that need it', function () {
    // Without numeric first Laravel compares string LENGTH: "9" passes max: and
    // "1000" fails it for the wrong reason, and min: rejects nothing.
    foreach (['items.*.quantity', 'items.*.unit_cost_display'] as $key) {
        $rules = (new OrderItemInput)->rules()[$key];
        $numeric = array_search('numeric', $rules, true);

        expect($numeric)->not->toBeFalse();

        foreach (['min:0.01', 'max:999999999999999.99'] as $bounded) {
            if (in_array($bounded, $rules, true)) {
                expect(array_search($bounded, $rules, true))->toBeGreaterThan($numeric);
            }
        }
    }
});

test('rules cover the canonical row keys and require at least one row', function () {
    $rules = (new OrderItemInput)->rules();

    expect($rules)->toHaveKeys([
        'items',
        'items.*.item_id',
        'items.*.item',
        'items.*.description',
        'items.*.quantity',
        'items.*.unit_cost_display',
        'items.*.breakdowns.*.description',
        'items.*.breakdowns.*.qty',
    ])
        ->and($rules['items'])->toBe(['required', 'array', 'min:1'])
        ->and($rules['items.*.item_id'])->toBe(['required', 'integer'])
        ->and($rules['items.*.quantity'])->toBe(['required', 'numeric', 'min:0.01'])
        ->and($rules['items.*.breakdowns.*.qty'])->toBe(['nullable', 'numeric']);
});

test('messages name every required row field', function () {
    $messages = (new OrderItemInput)->messages();

    expect($messages)->toHaveKeys([
        'items.*.item_id.required',
        'items.*.item.required',
        'items.*.description.required',
        'items.*.quantity.required',
        'items.*.quantity.min',
        'items.*.unit_cost_display.required',
    ]);
});

test('prepareForValidation converts the display string to a number and nothing else', function () {
    $component = itemInput();

    $prepared = $component->prepareForValidation([
        'type' => 'sales',
        'items' => [
            ['item' => 'a', 'unit_cost_display' => '1,250.00', 'quantity' => '2'],
            ['item' => 'b', 'quantity' => 1],
        ],
    ]);

    expect($prepared['items'][0]['unit_cost_display'])->toBe(1250.0)
        ->and($prepared['items'][0]['quantity'])->toBe('2')
        ->and($prepared['items'][1]['quantity'])->toBe(1)
        ->and($prepared['type'])->toBe('sales');
});

test('prepareForValidation tolerates a missing or malformed items payload', function () {
    $component = itemInput();

    expect($component->prepareForValidation(['type' => 'sales']))->toBe(['type' => 'sales'])
        ->and($component->prepareForValidation(['items' => 'not an array']))->toBe(['items' => 'not an array'])
        ->and($component->prepareForValidation(['items' => ['a string, not a row']]))
        ->toBe(['items' => ['a string, not a row']]);
});

// ------------------------------------------------------------------- wiring

test('type and orderId are locked against browser tampering', function () {
    // The Feature test proves the runtime effect; this proves the attribute
    // survived editing, which is what would silently re-open a stored XSS-ish
    // hole: with $type writable, a crafted payload would point the particulars
    // form at the other module's catalog.
    foreach (['type', 'orderId'] as $property) {
        $attributes = (new ReflectionProperty(OrderItemInput::class, $property))
            ->getAttributes(Locked::class);

        expect($attributes)->toHaveCount(1);
    }
});

test('the event listeners stay bound to the events the view dispatches', function () {
    $expected = [
        'selectOrderItem' => 'selectOrderItem',
        'removeOrderRow' => 'removeOrderRow',
        'validate-form' => 'validateForm',
    ];

    foreach ($expected as $event => $method) {
        $parameters = (new ReflectionMethod(OrderItemInput::class, $method))
            ->getAttributes(On::class)[0] ?? null;

        expect($parameters)->not->toBeNull()
            ->and($parameters->getArguments()[0])->toBe($event);
    }
});
