<?php

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;

/*
|--------------------------------------------------------------------------
| The particulars payload these tests post
|--------------------------------------------------------------------------
| Every store/update below posts the NATIVE array the four pages post:
|
|   item_group[N][id|item_id|item|description|quantity|unit_cost_display]
|   item_group[N][breakdowns][J][id|description|qty]
|
| It used to be `so_lines => json_encode($lines)` with a browser-authored
| total_amount and a browser-multiplied per-line `subtotal`. All three are gone:
| the money is derived in BaseOrderController::persistLine from quantity x
| unit_cost_display and summed into $order->amount, so posting either of them is
| no longer part of any contract. One test below posts them anyway, to prove the
| server ignores them.
|
| NOTE: this file CANNOT RUN. tests/Pest.php:15-17 binds Tests\TestCase only
| ->in('Feature'), so a Feature test boots the application and dies at
| tests/TestCase.php:19 on the sqlite connection -- sqlite is forced, there is no
| test database file, and 18 models hardcode protected $connection = 'mysql2'.
| It is kept as the honest record of the HTTP contract. The executable
| substitute is tests/Unit/Controllers/Inflows/OrderParticularsPayloadContractTest.
|
*/

/**
 * The scalar document fields OrderStoreRequest requires.
 *
 * date, status and customer_id back NOT NULL columns on sales_orders, so a
 * payload without them is rejected before it is ever persisted -- the test would
 * then fail for the wrong reason, on the wrong field. project_id is nullable as
 * a RULE but not in practice: BaseOrderController::store calls
 * attachCustomerToProject($order->project, ...) and that helper dereferences
 * $project->customers() unguarded, so a null project is a fatal error rather than
 * a validation message. The pair comes off a factory-built order so the customer
 * and the project are guaranteed to exist and to belong together.
 */
function portalSalesOrderDocument(array $overrides = []): array
{
    $template = SalesOrder::factory()->create(['category' => 'sales']);

    return array_merge([
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $template->customer_id,
        'project_id' => $template->project_id,
    ], $overrides);
}

/** One posted particulars row, in the shape the component submits. */
function portalSalesOrderLine(array $overrides = []): array
{
    return array_merge([
        'id' => null,
        'item_id' => null,
        'item' => 'Steel Rebar 12mm',
        'description' => 'Grade 40 deformed bar',
        'quantity' => 2,
        'unit_cost_display' => '450.75',
        'breakdowns' => [],
    ], $overrides);
}

beforeEach(function () {
    // $this->actingAs(
    //     so::factory()->create(['email' => 'admin@admin.com'])
    // );
    $this->signInClient();
    $this->seed(\Database\Seeders\CustomerSeeder::class);
    $this->seed(\Database\Seeders\SolarFlowSeeder::class);

    $this->withoutExceptionHandling();
});

test('displays index view with sales orders', function () {
    $orders = SalesOrder::factory()
        ->count(5)
        ->create(['category' => 'sales']);

    $response = $this->get(route('portal.sales-orders.index'));

    //make sure the route is correct
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.sales-orders.index') //Make sure the file is located correctly
        ->assertViewHas('orders');
});

test('stores the sales orders and their line items', function () {
    $item = ProductItem::factory()->create(['amount' => 450.75, 'duration' => 2.5]);
    $document = portalSalesOrderDocument();

    $this->post(route('portal.sales-orders.store'), array_merge($document, [
        'item_group' => [portalSalesOrderLine([
            'item_id' => $item->id,
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    $this->assertDatabaseHas('sales_orders', ['id' => $order->id]);

    // The line itself, with money derived server-side.
    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'item' => 'Steel Rebar 12mm',
        'description' => 'Grade 40 deformed bar',
        'qty' => 2,
        'unit_cost' => 450.75,
        'amount' => 901.50,
        'item_id' => $item->id,
    ]);

    $this->assertEquals(901.50, $order->amount);
});

test('a fractional quantity is not truncated in the subtotal', function () {
    $item = ProductItem::factory()->create(['amount' => 100, 'duration' => 2.5]);

    $this->post(route('portal.sales-orders.store'), array_merge(portalSalesOrderDocument(), [
        'item_group' => [portalSalesOrderLine([
            'item_id' => $item->id,
            'item' => 'Half day supervision',
            'description' => '2.5 hours',
            'quantity' => 2.5,
            'unit_cost_display' => '100.00',
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    // The old OrderComponent used intval(), which turned 2.5 into 2 and stored
    // 200. sales_order_items.qty is decimal(12,2), so the half survives.
    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'qty' => 2.5,
        'amount' => 250.00,
    ]);

    $this->assertEquals(250.00, $order->amount);
});

test('the order total ignores a browser posted total_amount', function () {
    $item = ProductItem::factory()->create(['amount' => 10, 'duration' => 1]);

    $this->post(route('portal.sales-orders.store'), array_merge(portalSalesOrderDocument(), [
        'total_amount' => 999999,   // must not be trusted
        'item_group' => [portalSalesOrderLine([
            'item_id' => $item->id,
            'item' => 'One cheap line',
            'description' => 'desc',
            'quantity' => 1,
            'unit_cost_display' => '10.00',
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    $this->assertEquals(10.00, $order->amount);
    $this->assertDatabaseHas('sales_orders', ['id' => $order->id, 'amount' => 10.00]);
});

test('a browser posted line subtotal is not trusted either', function () {
    $item = ProductItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $this->post(route('portal.sales-orders.store'), array_merge(portalSalesOrderDocument(), [
        'item_group' => [portalSalesOrderLine([
            'item_id' => $item->id,
            'item' => 'Line with a lying subtotal',
            'description' => 'desc',
            'quantity' => 2,
            'unit_cost_display' => '100.00',
            // The per-line field the old payload carried. 2 x 100 = 200.
            'subtotal' => 1,
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'amount' => 200.00,
    ]);

    $this->assertEquals(200.00, $order->amount);
});

test('saving twice does not duplicate line or breakdown rows', function () {
    $item = ProductItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $payload = array_merge(portalSalesOrderDocument(), [
        'item_group' => [portalSalesOrderLine([
            'item_id' => $item->id,
            'item' => 'Repeatable line',
            'description' => 'desc',
            'quantity' => 1,
            'unit_cost_display' => '100.00',
            'breakdowns' => [['id' => null, 'description' => 'part one', 'qty' => 1]],
        ])],
    ]);

    $this->post(route('portal.sales-orders.store'), $payload);
    $order = SalesOrder::latest('id')->first();

    // Now update, carrying the persisted ids exactly as the component would.
    $line = $order->salesOrderItems()->first();
    $payload['item_group'][0]['id'] = $line->id;
    $payload['item_group'][0]['breakdowns'][0]['id'] = $line->itemBreakdowns()->first()->id;

    $this->put(route('portal.sales-orders.update', encrypt($order->code)), $payload);
    $this->put(route('portal.sales-orders.update', encrypt($order->code)), $payload);

    // This is the defect the old update path had: no breakdown id was ever
    // posted, so updateOrCreate matched nothing and recreated the row.
    $this->assertCount(1, $order->refresh()->salesOrderItems);
    $this->assertCount(1, $order->salesOrderItems()->first()->itemBreakdowns);
    $this->assertDatabaseCount('order_item_breakdowns', 1);
});

test('removing a line from the payload removes it from the order', function () {
    $item = ProductItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $order = SalesOrder::factory()->create(['category' => 'sales']);
    $kept = $order->salesOrderItems()->create([
        'item' => 'Kept', 'description' => 'k',
        'qty' => 1, 'unit_cost' => 100, 'amount' => 100, 'item_id' => $item->id,
    ]);
    $order->salesOrderItems()->create([
        'item' => 'To be removed', 'description' => 'x',
        'qty' => 1, 'unit_cost' => 100, 'amount' => 100, 'item_id' => $item->id,
    ]);

    $other = SalesOrder::factory()->create(['category' => 'sales']);
    $otherLine = $other->salesOrderItems()->create([
        'item' => 'Untouched', 'description' => 'y',
        'qty' => 1, 'unit_cost' => 50, 'amount' => 50, 'item_id' => $item->id,
    ]);

    // Counted WITH the trashed rows and before the request, so "unchanged" is a
    // literal rather than a comparison of two queries that both exclude
    // soft-deleted rows -- which is what assertSame($other->salesOrderItems()
    // ->count(), SalesOrderItem::where(...)->count()) amounted to, and it held
    // however pruneLines() behaved.
    $otherLinesBefore = SalesOrderItem::withTrashed()->where('sales_order_id', $other->id)->count();

    // The payload carries only the line that survived, which is what the
    // component posts once a row is removed in the UI. It CANNOT be empty:
    // OrderStoreRequest declares item_group with min:1, and that is deliberate
    // -- pruneLines()'s "an empty kept-ids list prunes every line" branch is
    // unreachable for exactly that reason, and whereNotIn('id', []) is a SQL
    // syntax error. So "remove every line" is not a state the form can reach,
    // and this asserts the nearest reachable one.
    $this->put(route('portal.sales-orders.update', encrypt($order->code)), [
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $order->customer_id,
        'project_id' => $order->project_id,
        'item_group' => [portalSalesOrderLine([
            'id' => $kept->id,
            'item_id' => $item->id,
            'item' => 'Kept',
            'description' => 'k',
            'quantity' => 1,
            'unit_cost_display' => '100.00',
        ])],
    ]);

    $this->assertSoftDeleted('sales_order_items', [
        'sales_order_id' => $order->id, 'item' => 'To be removed',
    ]);

    // The survivor is not merely still present, it is still LIVE. assertDatabaseHas
    // goes through the query builder, which does not apply the SoftDeletes scope,
    // so without the explicit `deleted_at => null` this pair would also pass with
    // the survivor soft deleted alongside the removed one.
    $this->assertDatabaseHas('sales_order_items', [
        'id' => $kept->id, 'sales_order_id' => $order->id, 'deleted_at' => null,
    ]);

    // Another order's line is untouched. pruneLines() filters through the
    // relation, so this is the assertion a missing owner filter cannot pass --
    // and `deleted_at => null` is what makes it one.
    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $other->id, 'item' => 'Untouched', 'deleted_at' => null,
    ]);

    // And the OTHER order's line count is untouched by this order's prune. The
    // factory seeds extra lines, so the pre-request WITH-TRASHED count is the
    // literal that distinguishes "the filter works" from "nothing was deleted
    // anywhere"; the second half then proves none of them is soft deleted.
    $this->assertSame(
        $otherLinesBefore,
        SalesOrderItem::withTrashed()->where('sales_order_id', $other->id)->count()
    );
    $this->assertSame($otherLinesBefore, $other->salesOrderItems()->count());
    $this->assertFalse($otherLine->fresh()->trashed());
});

test('deleting a line also soft deletes its breakdowns', function () {
    $item = ProductItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $order = SalesOrder::factory()->create(['category' => 'sales']);
    $kept = $order->salesOrderItems()->create([
        'item' => 'Kept', 'description' => 'k',
        'qty' => 1, 'unit_cost' => 100, 'amount' => 100, 'item_id' => $item->id,
    ]);
    $doomed = $order->salesOrderItems()->create([
        'item' => 'Has breakdowns', 'description' => 'x',
        'qty' => 2, 'unit_cost' => 100, 'amount' => 200, 'item_id' => $item->id,
    ]);
    $breakdown = $doomed->itemBreakdowns()->create(['description' => 'chunk', 'qty' => '2']);

    $this->put(route('portal.sales-orders.update', encrypt($order->code)), [
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $order->customer_id,
        'project_id' => $order->project_id,
        'item_group' => [portalSalesOrderLine([
            'id' => $kept->id,
            'item_id' => $item->id,
            'item' => 'Kept',
            'description' => 'k',
            'quantity' => 1,
            'unit_cost_display' => '100.00',
        ])],
    ]);

    $this->assertSoftDeleted('sales_order_items', ['id' => $doomed->id]);

    // The old mass delete at BaseOrderController::pruneLines never fired the
    // `deleting` observer, so the breakdown survived as an orphan.
    $this->assertSoftDeleted('order_item_breakdowns', ['id' => $breakdown->id]);
});

test('a status flag is not duplicated when the status does not change', function () {
    $item = ProductItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $payload = array_merge(portalSalesOrderDocument(), [
        'item_group' => [portalSalesOrderLine([
            'item_id' => $item->id, 'item' => 'Line', 'description' => 'd',
            'quantity' => 1, 'unit_cost_display' => '100.00',
        ])],
    ]);

    $this->post(route('portal.sales-orders.store'), $payload);
    $order = SalesOrder::latest('id')->first();

    $this->assertCount(1, $order->statusFlags);

    $payload['item_group'][0]['id'] = $order->salesOrderItems()->first()->id;

    $this->put(route('portal.sales-orders.update', encrypt($order->code)), $payload);
    $this->put(route('portal.sales-orders.update', encrypt($order->code)), $payload);

    // Three saves, one Draft flag. The old updateOrder appended one per save.
    $this->assertCount(1, $order->refresh()->statusFlags);
});

test('a changed status still writes a flag', function () {
    $item = ProductItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $payload = array_merge(portalSalesOrderDocument(), [
        'item_group' => [portalSalesOrderLine([
            'item_id' => $item->id, 'item' => 'Line', 'description' => 'd',
            'quantity' => 1, 'unit_cost_display' => '100.00',
        ])],
    ]);

    $this->post(route('portal.sales-orders.store'), $payload);
    $order = SalesOrder::latest('id')->first();

    $payload['status'] = 'sent';
    $payload['item_group'][0]['id'] = $order->salesOrderItems()->first()->id;

    $this->put(route('portal.sales-orders.update', encrypt($order->code)), $payload);

    // The guard has to suppress the DUPLICATE without suppressing the CHANGE.
    $this->assertCount(2, $order->refresh()->statusFlags);
    $this->assertSame('Sent to client', $order->currentStatus()->name);
});

test('updates the sales order', function () {
    $item = ProductItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $order = SalesOrder::factory()->create(['category' => 'sales']);

    $response = $this->put(route('portal.sales-orders.update', encrypt($order->code)), [
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $order->customer_id,
        'project_id' => $order->project_id,
        'item_group' => [portalSalesOrderLine([
            'item_id' => $item->id,
            'item' => 'Edited line',
            'description' => 'edited',
            'quantity' => 4,
            'unit_cost_display' => '250.00',
        ])],
    ]);

    $this->assertDatabaseHas('sales_orders', ['id' => $order->id]);

    // The saved total is the SUM OF THE LINES, which is the whole point of
    // deriving it: four at 250.00 is 1000.00 whatever the browser posted.
    $this->assertEquals(1000.00, $order->refresh()->amount);

    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'item' => 'Edited line',
        'qty' => 4,
        'unit_cost' => 250.00,
        'amount' => 1000.00,
    ]);

    $response
        ->assertRedirect()
        ->assertSessionHas('success', 'Sales Order entry updated!');
});

test('soft deletes the sales order', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);

    $response = $this->delete(route('portal.sales-orders.destroy', $order));

    $response->assertRedirect(route('portal.sales-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);
});

test('restore the sales order', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);

    $response = $this->delete(route('portal.sales-orders.destroy', $order));

    $response->assertRedirect(route('portal.sales-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.sales-orders.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.sales-orders.archives');

    $response = $this->get(route('portal.sales-orders.restore', $order->id));

    $response->assertRedirect(route('portal.sales-orders.archives'));

    //This is for normal delete
    $this->assertDatabaseHas('sales_orders', ['id' => $order->id, 'deleted_at' => null]);
});

test('force deletes the sales order', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);

    $response = $this->delete(route('portal.sales-orders.destroy', $order));

    $response->assertRedirect(route('portal.sales-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.sales-orders.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.sales-orders.archives');

    $response = $this->delete(route('portal.sales-orders.forceDelete', $order->id));

    $response->assertRedirect(route('portal.sales-orders.archives'));

    //This is for normal delete
    $this->assertModelMissing($order);
});

test('upload main file on sales order', function () {
    // Create a test file
    //$file = File::create('test.pdf', 100, 'application/pdf');
    $order = SalesOrder::factory()
        ->create(['category' => 'sales']);

    // Create a file upload object
    $fileFactory = new FileFactory();

    //$fileUpload = $fileFactory->create($file->getPathname(), $file->getClientOriginalName(), $file->getClientMimeType(), $file->getSize(), null, true);
    $pdfFile = $fileFactory->create('test.pdf', 100, 'application/pdf');

    $data = [
        'entity_upload_file' => $pdfFile,
    ];

    $response = $this->post(route('portal.sales-orders.upload', encrypt($order->code)), $data);
    expect(storage_path('app/sales-orders/'.$order->organization->code.'/'.$order->attachments()->first()->name))->toBeFile();
    //$response->assertRedirect(route('portal.sales-orders.show',encrypt($order->code)));
});
