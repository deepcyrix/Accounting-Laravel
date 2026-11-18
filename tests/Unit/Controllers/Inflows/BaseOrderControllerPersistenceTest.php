<?php

use App\Models\Inflows\OrderItemBreakdown;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use Illuminate\Container\Container;
use Illuminate\Database\Capsule\Manager as Capsule;
use Spatie\Activitylog\PendingActivityLog;

use function Tests\Support\OrderSavePath\callSavePath;
use function Tests\Support\OrderSavePath\column;
use function Tests\Support\OrderSavePath\existingLinesOf;
use function Tests\Support\OrderSavePath\orderSavePathSetup;
use function Tests\Support\OrderSavePath\orderSavePathTeardown;
use function Tests\Support\OrderSavePath\orderStub;
use function Tests\Support\OrderSavePath\postedRow;

/*
|--------------------------------------------------------------------------
| Executable gate for the order particulars save path
|--------------------------------------------------------------------------
|
| tests/Feature/.../OrderControllerTest.php CANNOT run: a Feature test dies at
| tests/TestCase.php:19 on the sqlite connection (no test database, 18 models
| hardcode protected $connection = 'mysql2'). That test owns the HTTP contract
| and keeps it.
|
| This file is the substitute gate, and it is NOT a structural gate -- the
| helpers are executed against a REAL database. The harness (an sqlite Capsule
| standing in for the application's mysql connection, the production models
| used unmodified, and the schema the save path writes to) lives in
| tests/Unit/Support/order-save-path-harness.php and is required below.
| BaseOrderControllerMoneyDerivationTest.php requires the same harness, which is
| why the schema and the stubs are shared rather than declared twice.
|
| What the three properties below have in common is that the assertion is the
| ROW, not the argument: all of them were got wrong by the old `so_lines`
| reader, and a mock of the static updateOrCreate would pin the argument while
| being unable to show what it did to the data.
|
|   - a line id that is not this order's own is never used as an updateOrCreate
|     key, and never moves another order's line onto this one;
|   - a breakdown id that does not already belong to THAT line is never used as
|     an updateOrCreate key either -- the same re-parenting one level down;
|   - deleting is done through model instances, so the `deleting` observer
|     cascades to breakdowns. A mass delete on a soft-deleting model does still
|     set deleted_at on the row itself, so that is not the distinguishing
|     assertion; the live CHILD row is.
|
*/

require_once __DIR__.'/../../Support/order-save-path-harness.php';

beforeEach(orderSavePathSetup());
afterEach(orderSavePathTeardown());

test('a line id belonging to another order is never used as an updateOrCreate key', function () {
    // Line 10 is ours, line 50 belongs to another order.
    Capsule::table('sales_order_items')->insert([
        ['id' => 10, 'sales_order_id' => 1, 'item' => 'Ours', 'qty' => 1, 'unit_cost' => 10, 'amount' => 10],
        ['id' => 50, 'sales_order_id' => 2, 'item' => 'Theirs', 'qty' => 1, 'unit_cost' => 20, 'amount' => 20],
    ]);

    $soi = callSavePath('persistLine', [
        orderStub(1),
        postedRow(['id' => 50, 'item' => 'Posted against a foreign id']),
        existingLinesOf(1),
    ]);

    // The victim's row is untouched: same owner, same name, same money.
    expect(column('sales_order_items', 50, 'sales_order_id'))->toBe(2)
        ->and(column('sales_order_items', 50, 'item'))->toBe('Theirs')
        ->and((float) column('sales_order_items', 50, 'amount'))->toEqualWithDelta(20.0, 0.001);

    // The foreign key was not used, so a NEW row was created under this order.
    expect($soi->id)->not->toBe(50)
        ->and($soi->sales_order_id)->toBe(1)
        ->and($soi->item)->toBe('Posted against a foreign id');

    expect(Capsule::table('sales_order_items')->where('sales_order_id', 1)->count())->toBe(2);
});

test('a line id belonging to this order is reused, so repeated saves do not duplicate lines', function () {
    Capsule::table('sales_order_items')->insert([
        ['id' => 10, 'sales_order_id' => 1, 'item' => 'Ours', 'qty' => 1, 'unit_cost' => 10, 'amount' => 10],
    ]);

    $first = callSavePath('persistLine', [orderStub(1), postedRow(['id' => 10]), existingLinesOf(1)]);
    $second = callSavePath('persistLine', [orderStub(1), postedRow(['id' => 10, 'quantity' => 5]), existingLinesOf(1)]);

    expect($first->id)->toBe(10)
        ->and($second->id)->toBe(10)
        ->and(Capsule::table('sales_order_items')->where('sales_order_id', 1)->count())->toBe(1)
        ->and((float) column('sales_order_items', 10, 'qty'))->toEqualWithDelta(5.0, 0.001);
});

test('a breakdown id belonging to another line is never used as an updateOrCreate key', function () {
    // Line 10 is ours and owns breakdown 100. Line 50 is another order's, and
    // owns breakdown 500.
    Capsule::table('sales_order_items')->insert([
        ['id' => 10, 'sales_order_id' => 1, 'item' => 'Ours', 'qty' => 1, 'unit_cost' => 10, 'amount' => 10],
        ['id' => 50, 'sales_order_id' => 2, 'item' => 'Theirs', 'qty' => 1, 'unit_cost' => 20, 'amount' => 20],
    ]);
    Capsule::table('order_item_breakdowns')->insert([
        ['id' => 100, 'sales_order_item_id' => 10, 'description' => 'Our slice', 'qty' => 1],
        ['id' => 500, 'sales_order_item_id' => 50, 'description' => 'Their slice', 'qty' => 1],
    ]);

    $soi = callSavePath('persistLine', [
        orderStub(1),
        postedRow(['id' => 10, 'breakdowns' => [
            ['id' => 500, 'description' => 'Posted against a foreign id', 'qty' => 1],
        ]]),
        existingLinesOf(1),
    ]);

    // The victim's breakdown was not re-parented onto our line.
    expect(column('order_item_breakdowns', 500, 'sales_order_item_id'))->toBe(50)
        ->and(column('order_item_breakdowns', 500, 'description'))->toBe('Their slice');

    // A new breakdown was written under our line instead.
    $fresh = OrderItemBreakdown::where('sales_order_item_id', $soi->id)
        ->where('description', 'Posted against a foreign id')
        ->first();

    expect($fresh)->not->toBeNull()
        ->and($fresh->id)->not->toBe(500);

    // Our own breakdown was not kept, so it was pruned -- through the model, so
    // soft deleted rather than hard deleted.
    expect(column('order_item_breakdowns', 100, 'deleted_at'))->not->toBeNull();
});

test('a breakdown id already belonging to the line is reused, so repeated saves are idempotent', function () {
    Capsule::table('sales_order_items')->insert([
        ['id' => 10, 'sales_order_id' => 1, 'item' => 'Ours', 'qty' => 1, 'unit_cost' => 10, 'amount' => 10],
    ]);
    Capsule::table('order_item_breakdowns')->insert([
        ['id' => 100, 'sales_order_item_id' => 10, 'description' => 'First name', 'qty' => 1],
    ]);

    $row = postedRow(['id' => 10, 'breakdowns' => [
        ['id' => 100, 'description' => 'Renamed slice', 'qty' => 2],
    ]]);

    callSavePath('persistLine', [orderStub(1), $row, existingLinesOf(1)]);
    callSavePath('persistLine', [orderStub(1), $row, existingLinesOf(1)]);

    // One row, same id, edited in place. Before the payload carried an id this
    // recreated the breakdown on every save.
    expect(Capsule::table('order_item_breakdowns')->whereNull('deleted_at')->count())->toBe(1)
        ->and(column('order_item_breakdowns', 100, 'description'))->toBe('Renamed slice')
        ->and((float) column('order_item_breakdowns', 100, 'qty'))->toEqualWithDelta(2.0, 0.001);
});

test('a line posted without a breakdowns key does not throw and writes no breakdown rows', function () {
    $row = postedRow();
    unset($row['breakdowns']);

    $soi = callSavePath('persistLine', [orderStub(1), $row, existingLinesOf(1)]);

    expect($soi)->toBeInstanceOf(SalesOrderItem::class)
        ->and(Capsule::table('order_item_breakdowns')->count())->toBe(0);
});

test('money is derived from the posted quantity and cost, not from a posted total', function () {
    $soi = callSavePath('persistLine', [
        orderStub(1),
        postedRow([
            'quantity' => 3,
            'unit_cost_display' => '1,250.50',
            'total_amount' => '99999999.99',
        ]),
        existingLinesOf(1),
    ]);

    expect((float) $soi->unit_cost)->toEqualWithDelta(1250.50, 0.001)
        ->and((float) $soi->qty)->toEqualWithDelta(3.0, 0.001)
        ->and((float) $soi->amount)->toEqualWithDelta(3751.50, 0.001);
});

test('pruning a line soft deletes it and cascades the soft delete to its breakdowns', function () {
    Capsule::table('sales_order_items')->insert([
        ['id' => 10, 'sales_order_id' => 1, 'item' => 'Kept', 'qty' => 1, 'unit_cost' => 10, 'amount' => 10],
        ['id' => 11, 'sales_order_id' => 1, 'item' => 'Removed', 'qty' => 1, 'unit_cost' => 20, 'amount' => 20],
    ]);
    Capsule::table('order_item_breakdowns')->insert([
        ['id' => 100, 'sales_order_item_id' => 10, 'description' => 'Kept slice', 'qty' => 1],
        ['id' => 110, 'sales_order_item_id' => 11, 'description' => 'Orphaned slice', 'qty' => 1],
    ]);

    callSavePath('pruneLines', [orderStub(1), [10]]);

    // Instance delete: the row SURVIVES with deleted_at set. A mass delete on a
    // soft-deleting model also sets deleted_at (SoftDeletingScope turns it into a
    // bulk update), which is why the assertion below has to be the CASCADE, not
    // deleted_at itself -- the row being soft-deleted does not discriminate.
    expect(Capsule::table('sales_order_items')->where('id', 11)->count())->toBe(1)
        ->and(column('sales_order_items', 11, 'deleted_at'))->not->toBeNull()
        ->and(column('sales_order_items', 10, 'deleted_at'))->toBeNull();

    // The `deleting` observer reached the breakdown, and THAT is the whole reason
    // the delete goes through instances: a mass update leaves the child row live.
    expect(Capsule::table('order_item_breakdowns')->where('id', 110)->count())->toBe(1)
        ->and(column('order_item_breakdowns', 110, 'deleted_at'))->not->toBeNull()
        ->and(column('order_item_breakdowns', 100, 'deleted_at'))->toBeNull();
});

test('a status flag is written only when the status actually changes', function () {
    $order = orderStub(1);

    callSavePath('recordStatus', [$order, 'draft', 'created']);
    callSavePath('recordStatus', [$order, 'draft', 'updated']);
    callSavePath('recordStatus', [$order, 'sent', 'updated']);

    $names = Capsule::table('status_flags')->orderBy('id')->pluck('name')->all();

    expect($names)->toBe(['Draft', 'Sent to client'])
        ->and(Capsule::table('status_flags')->where('name', 'Draft')->value('remarks'))
        ->toBe(' draft created');
});

test('a second save with an unchanged status leaves the trail and the activity log alone', function () {
    $order = orderStub(1);

    callSavePath('recordStatus', [$order, 'draft', 'updated']);
    callSavePath('recordStatus', [$order, 'draft', 'updated']);

    /** @var OrderSaveStubPendingActivityLog $pending */
    $pending = Container::getInstance()->make(PendingActivityLog::class);

    expect(Capsule::table('status_flags')->count())->toBe(1)
        ->and($pending->logger()->logs)->toBe(['drafted']);
});

test('saving an Approved by client order does not regress it to Draft', function () {
    $order = orderStub(1);

    Capsule::table('status_flags')->insert([
        'flaggable_type' => SalesOrder::class,
        'flaggable_id' => 1,
        'name' => 'Approved by client',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // The backoffice Document Data Save posts status=draft for any
    // non-Sent order; that post must not move an approved order back.
    callSavePath('recordStatus', [$order, 'draft', 'updated']);

    $names = Capsule::table('status_flags')->orderBy('id')->pluck('name')->all();

    expect($names)->toBe(['Approved by client']);
});
