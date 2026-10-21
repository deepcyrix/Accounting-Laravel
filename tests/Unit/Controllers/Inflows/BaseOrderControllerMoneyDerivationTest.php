<?php

use App\Http\Requests\Orders\OrderUpdateRequest;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use Illuminate\Database\Capsule\Manager as Capsule;

use function Tests\Support\OrderSavePath\callSavePath;
use function Tests\Support\OrderSavePath\column;
use function Tests\Support\OrderSavePath\insertLine;
use function Tests\Support\OrderSavePath\liveRows;
use function Tests\Support\OrderSavePath\newOrder;
use function Tests\Support\OrderSavePath\orderSavePathSetup;
use function Tests\Support\OrderSavePath\orderSavePathTeardown;
use function Tests\Support\OrderSavePath\persistedOrder;
use function Tests\Support\OrderSavePath\postedOrderRequest;
use function Tests\Support\OrderSavePath\postedRow;

/*
|--------------------------------------------------------------------------
| The money the save path derives, as rows in a real database
|--------------------------------------------------------------------------
| This is the executable half of the order-particulars regression net.
| tests/Unit/Controllers/Inflows/OrderParticularsPayloadContractTest.php reads
| the controller as TEXT; this file EXECUTES it. The difference matters because
| every claim that refactor actually made is a claim about a NUMBER, and a
| source string cannot check a number:
|
|   - storeOrder() and updateOrder() set $order->amount to the sum of the line
|     amounts they just persisted, and no posted figure can reach it;
|   - a line's qty keeps its fraction. The legacy OrderComponent read the same
|     field with intval(), so a 2.5 hour supervision line was stored as 2 hours
|     and billed 200.00 against a true 250.00 -- and catalog `duration` is
|     decimal(8,2), so a fraction is the NORMAL case, not a rounding artefact.
|
| The Feature tests that state the same thing cannot run (tests/Pest.php:15-17
| binds Tests\TestCase only ->in('Feature'); a Feature test dies at
| tests/TestCase.php:19 on the sqlite connection), so before this file existed
| the central server-side-money claim of the refactor had NO executable coverage
| at all: mutating storeOrder() to trust a posted order total left all 325
| passing Unit tests green.
|
| HOW this reaches a controller method without HTTP. storeOrder() and
| updateOrder() are protected, so callSavePath() invokes them reflectively --
| the same trick BaseOrderControllerPersistenceTest.php uses, against the same
| sqlite Capsule harness (tests/Unit/Support/order-save-path-harness.php). The
| request is a REAL FormRequest built by Request::create(), so
| `$request->input('item_group')` and the magic `$request->date` read a genuine
| POST body rather than an ArrayAccess stand-in that might quietly lack some
| parent behaviour the method under test depends on.
|
| What is therefore still out of reach, and belongs to the FormRequest gates and
| the unrunnable Feature tests: the HTTP layer, organization scoping of the
| catalog, the exists rule, and prepareForValidation()'s comma stripping (NOT
| called here on purpose -- it is the request's pre-processing, and running it
| would make these assertions about the request instead of the controller).
|
*/

require_once __DIR__.'/../../Support/order-save-path-harness.php';

beforeEach(orderSavePathSetup());
afterEach(orderSavePathTeardown());

/**
 * The scalar document fields both write paths copy off the request, plus the
 * particular(s) posted for this save.
 *
 * `order_total`, `total_amount` and a per-line `subtotal` are NOT here: each
 * test that cares about them passes them in explicitly, so the field is absent
 * from the payload by default and its presence in a test is visible in that
 * test rather than smeared across the whole file.
 */
function orderDocument(array $lines, array $overrides = []): array
{
    return array_merge([
        'date' => '2026-01-05',
        'status' => 'draft',
        'customer_id' => 1,
        'project_id' => 2,
        'item_group' => $lines,
    ], $overrides);
}

/** The order total as it sits in the database, uncast. */
function storedOrderTotal(int $orderId): float
{
    return (float) column('sales_orders', $orderId, 'amount');
}

// ------------------------------------------------- C1: the total is the lines

test('the stored order total is the sum of the line amounts it persisted', function () {
    callSavePath('storeOrder', [
        newOrder(),
        postedOrderRequest(orderDocument([
            postedRow(['quantity' => 2, 'unit_cost_display' => '450.75']),
            postedRow(['item' => 'Second line', 'quantity' => 3, 'unit_cost_display' => '19.99']),
        ])),
    ]);

    $orderId = Capsule::table('sales_orders')->max('id');

    // 2 x 450.75 + 3 x 19.99 = 961.47. Neither line amount is a round number and
    // their sum is neither of them, so a total that came from anywhere but the sum
    // cannot land here.
    expect(liveRows('sales_order_items'))->toBe(2)
        ->and(storedOrderTotal($orderId))->toEqualWithDelta(961.47, 0.001)
        // And the total really is the sum, recomputed from the rows.
        ->and(storedOrderTotal($orderId))->toEqualWithDelta(
            (float) Capsule::table('sales_order_items')->sum('amount'),
            0.001
        );
});

test('a browser posted order total cannot reach the stored order total', function () {
    callSavePath('storeOrder', [
        newOrder(),
        postedOrderRequest(orderDocument(
            [postedRow(['quantity' => 1, 'unit_cost_display' => '10.00'])],
            // The old field name and a plausible new one, both hostile values.
            ['total_amount' => 999999, 'order_total' => 888888, 'subtotal' => 777777]
        )),
    ]);

    $orderId = Capsule::table('sales_orders')->max('id');

    // 10.00, not 999999. Every one of the posted figures above is an order of
    // magnitude away, so "the browser value was quietly preferred" is the only
    // reading of a failure here.
    expect(storedOrderTotal($orderId))->toEqualWithDelta(10.0, 0.001);
});

test('an update re-derives the total from the lines it just persisted', function () {
    persistedOrder(1);

    // One line at 10.00, and a line the payload does not mention at 500.00 --
    // which pruneLines() will remove, so the total must not keep counting it.
    insertLine(10, 1, ['item' => 'Kept', 'amount' => 10, 'qty' => 1, 'unit_cost' => 10]);
    insertLine(11, 1, ['item' => 'Removed', 'amount' => 500, 'qty' => 50, 'unit_cost' => 10]);

    $order = SalesOrder::find(1);

    callSavePath('updateOrder', [
        $order,
        postedOrderRequest(
            orderDocument(
                [
                    // A changed quantity on the kept line, and a brand new one.
                    postedRow(['id' => 10, 'quantity' => 4, 'unit_cost_display' => '10.00']),
                    postedRow(['item' => 'Added', 'quantity' => 1.5, 'unit_cost_display' => '20.00']),
                ],
                ['total_amount' => 999999, 'order_total' => 888888]
            ),
            OrderUpdateRequest::class
        ),
    ]);

    // 4 x 10.00 + 1.5 x 20.00 = 70.00. Not 1499.999, and not 10 + 500.
    expect(storedOrderTotal(1))->toEqualWithDelta(70.0, 0.001)
        ->and(liveRows('sales_order_items'))->toBe(2)
        // The pruned line is still a row (soft delete) but no longer counts.
        ->and((float) Capsule::table('sales_order_items')->whereNull('deleted_at')->sum('amount'))
        ->toEqualWithDelta(70.0, 0.001);
});

// ------------------------------------------- C2: the quantity keeps its fraction

test('a fractional line quantity survives into the stored qty and amount', function () {
    callSavePath('storeOrder', [
        newOrder(),
        postedOrderRequest(orderDocument([
            // The exact case the legacy OrderComponent got wrong.
            postedRow([
                'item' => 'Half day supervision',
                'description' => '2.5 hours on site',
                'quantity' => 2.5,
                'unit_cost_display' => '100.00',
            ]),
        ])),
    ]);

    $line = Capsule::table('sales_order_items')->first();

    // 2.5, not 2.  250.00, not 200.
    expect((float) $line->qty)->toEqualWithDelta(2.5, 0.001)
        ->and((float) $line->amount)->toEqualWithDelta(250.0, 0.001)
        ->and((float) $line->unit_cost)->toEqualWithDelta(100.0, 0.001)
        ->and(storedOrderTotal((int) $line->sales_order_id))->toEqualWithDelta(250.0, 0.001);
});

test('a fractional quantity comes back as a fraction, not as an int cast', function () {
    callSavePath('storeOrder', [
        newOrder(),
        postedOrderRequest(orderDocument([
            postedRow(['quantity' => 2.5, 'unit_cost_display' => '100.00']),
        ])),
    ]);

    $lineId = (int) Capsule::table('sales_order_items')->value('id');

    // Read back through the MODEL, which is where the value is consumed. This is
    // the assertion that fails under intval(): the row would hold 2, and every
    // assertion above comparing 2.5 with a float delta would also fail -- but
    // this one fails first and says so in its name.
    $line = SalesOrderItem::find($lineId);

    expect((float) $line->qty)->toEqualWithDelta(2.5, 0.001)
        ->and((float) $line->amount)->toEqualWithDelta(250.0, 0.001);
});

test('an update keeps a fractional quantity too, rather than halving it', function () {
    persistedOrder(1);
    insertLine(10, 1, ['item' => 'Supervision', 'qty' => 2.5, 'unit_cost' => 100, 'amount' => 250]);

    callSavePath('updateOrder', [
        SalesOrder::find(1),
        postedOrderRequest(
            orderDocument([postedRow(['id' => 10, 'quantity' => 2.5, 'unit_cost_display' => '100.00'])]),
            OrderUpdateRequest::class
        ),
    ]);

    expect((float) column('sales_order_items', 10, 'qty'))->toEqualWithDelta(2.5, 0.001)
        ->and((float) column('sales_order_items', 10, 'amount'))->toEqualWithDelta(250.0, 0.001)
        ->and(storedOrderTotal(1))->toEqualWithDelta(250.0, 0.001);
});

test('a per line posted subtotal cannot reach the stored line amount', function () {
    // The old payload carried the browser's own multiplication of quantity and
    // unit cost, and trusting it let a payload assert its own arithmetic. The
    // posted figures are deliberately wrong for the quantity and cost posted.
    callSavePath('storeOrder', [
        newOrder(),
        postedOrderRequest(orderDocument([
            postedRow([
                'quantity' => 2.5,
                'unit_cost_display' => '100.00',
                'subtotal' => 1.00,
                'amount' => 1.00,
            ]),
        ])),
    ]);

    $line = Capsule::table('sales_order_items')->first();

    expect((float) $line->amount)->toEqualWithDelta(250.0, 0.001)
        ->and(storedOrderTotal((int) $line->sales_order_id))->toEqualWithDelta(250.0, 0.001);
});

// ------------------------------------------------------------------- I2: prune

test('a line dropped from the payload is soft deleted and the survivor is not', function () {
    persistedOrder(1);
    insertLine(10, 1, ['item' => 'Kept', 'amount' => 10, 'qty' => 1, 'unit_cost' => 10]);
    insertLine(11, 1, ['item' => 'Dropped', 'amount' => 20, 'qty' => 1, 'unit_cost' => 20]);

    callSavePath('pruneLines', [SalesOrder::find(1), [10]]);

    // Counted with withTrashed() against LITERALS, not against a model query: on a
    // soft-deleting model both sides of `assertSame($x->count(), Model::where()->count())`
    // already exclude the deleted row, so the comparison holds whatever pruneLines()
    // did. The row surviving with deleted_at set is what proves the delete was
    // staged rather than skipped.
    expect(Capsule::table('sales_order_items')->count())->toBe(2)
        ->and(column('sales_order_items', 10, 'deleted_at'))->toBeNull()
        ->and(column('sales_order_items', 11, 'deleted_at'))->not->toBeNull()
        ->and(liveRows('sales_order_items'))->toBe(1);
});

test('pruning one order leaves another order s lines and rows alone', function () {
    persistedOrder(1);
    persistedOrder(2);
    insertLine(10, 1, ['item' => 'Mine', 'amount' => 10]);
    insertLine(11, 1, ['item' => 'Mine too', 'amount' => 20]);
    insertLine(50, 2, ['item' => 'Theirs', 'amount' => 999]);

    callSavePath('pruneLines', [SalesOrder::find(1), [10]]);

    // The other order's line is a LIVE row and still belongs to order 2. If the
    // owner filter were dropped -- which is the whole risk on shared tables, since
    // a Job Order and a Sales Order are both sales_orders rows -- this is where it
    // shows, and a soft-delete-scoped count would not show it at all.
    expect(Capsule::table('sales_order_items')->where('sales_order_id', 2)->count())->toBe(1)
        ->and(column('sales_order_items', 50, 'deleted_at'))->toBeNull()
        ->and(column('sales_order_items', 50, 'sales_order_id'))->toBe(2)
        ->and(liveRows('sales_order_items'))->toBe(2);
});

test('an update whose payload omits a line prunes it, and a job order cannot prune a sales order line', function () {
    persistedOrder(1, ['category' => 'service']);
    persistedOrder(2, ['category' => 'sales']);

    insertLine(10, 1, ['item' => 'Service line', 'amount' => 20]);
    insertLine(11, 1, ['item' => 'Also service', 'amount' => 30]);
    // A Sales Order line, in the same table, on the other order. Both order kinds
    // share sales_orders and sales_order_items, so the owner filter is the only
    // thing standing between a Job Order save and a Sales Order's line.
    insertLine(50, 2, ['item' => 'Sales line', 'amount' => 999]);

    callSavePath('updateOrder', [
        SalesOrder::find(1),
        postedOrderRequest(
            orderDocument([postedRow(['id' => 10, 'quantity' => 1, 'unit_cost_display' => '20.00'])]),
            OrderUpdateRequest::class
        ),
    ]);

    expect(column('sales_order_items', 11, 'deleted_at'))->not->toBeNull()
        ->and(column('sales_order_items', 10, 'deleted_at'))->toBeNull()
        ->and(column('sales_order_items', 50, 'deleted_at'))->toBeNull()
        ->and(column('sales_order_items', 50, 'sales_order_id'))->toBe(2)
        // 1 x 20.00, with the pruned 30.00 no longer counted.
        ->and(storedOrderTotal(1))->toEqualWithDelta(20.0, 0.001)
        ->and(storedOrderTotal(2))->toEqualWithDelta(0.0, 0.001);
});

test('pruning through a line model soft deletes its breakdowns, a mass delete would not', function () {
    persistedOrder(1);
    insertLine(10, 1, ['item' => 'Has breakdowns', 'amount' => 100]);
    insertLine(11, 1, ['item' => 'Removed', 'amount' => 100]);

    Capsule::table('order_item_breakdowns')->insert([
        ['id' => 100, 'sales_order_item_id' => 10, 'description' => 'Kept slice', 'qty' => 1],
        ['id' => 110, 'sales_order_item_id' => 11, 'description' => 'Orphaned slice', 'qty' => 1],
    ]);

    callSavePath('pruneLines', [SalesOrder::find(1), [10]]);

    // The line's own row surviving with deleted_at set does NOT discriminate --
    // a mass delete on a soft-deleting model does that too. The CHILD row is the
    // whole point: the old `pruneLines` did a mass query, which bypasses the
    // `deleting` observer, and the breakdown was left live and orphaned.
    expect(Capsule::table('order_item_breakdowns')->count())->toBe(2)
        ->and(column('order_item_breakdowns', 110, 'deleted_at'))->not->toBeNull()
        ->and(column('order_item_breakdowns', 100, 'deleted_at'))->toBeNull()
        ->and(liveRows('order_item_breakdowns'))->toBe(1);
});

test('deleting every line of an order leaves none live', function () {
    // The prune-everything branch is unreachable from a validated POST --
    // OrderStoreRequest declares item_group as required|array|min:1, and
    // whereNotIn('id', []) is a SQL syntax error -- so it is reached here
    // directly. It is pinned so that someone who relaxes min:1 finds out.
    persistedOrder(1);
    insertLine(10, 1, ['item' => 'One', 'amount' => 10]);
    insertLine(11, 1, ['item' => 'Two', 'amount' => 20]);

    callSavePath('pruneLines', [SalesOrder::find(1), []]);

    expect(liveRows('sales_order_items'))->toBe(0)
        ->and(Capsule::table('sales_order_items')->count())->toBe(2);
});
