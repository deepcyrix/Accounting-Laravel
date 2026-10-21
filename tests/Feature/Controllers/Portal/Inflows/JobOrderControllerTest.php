<?php

use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\Inflows\ServiceItem;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;

/*
|--------------------------------------------------------------------------
| A Job Order is a sales_orders row with category = 'service'
|--------------------------------------------------------------------------
| The particulars payload is the native item_group array the pages post, exactly
| as in the Sales Order test next door, and it lands in the SAME tables. That is
| the premise the whole consolidation rests on, so it is asserted rather than
| assumed: a Job Order line is a sales_order_items row, not a second table.
|
| The only per-module difference is the catalog the item is drawn from.
| OrderCatalog maps 'job-orders' to service_items and 'sales-orders' to
| product_items, and OrderStoreRequest::catalogTable() scopes the item_id exists
| rule to whichever that is. A regression there fails every Job Order save
| against the wrong table while a Sales Order test stays green, which is why the
| Job Order tests here build ServiceItem catalog rows and never a ProductItem.
|
| NOTE: this file CANNOT RUN -- see the header of the Sales Order test next
| door, and tests/Unit/Controllers/Inflows/OrderParticularsPayloadContractTest
| for the executable substitute.
|
*/

/**
 * The scalar document fields OrderStoreRequest requires, off a factory-built
 * Job Order. See portalSalesOrderDocument() for why project_id is mandatory in
 * practice despite being nullable as a rule.
 */
function portalJobOrderDocument(array $overrides = []): array
{
    $template = SalesOrder::factory()->create(['category' => 'service']);

    return array_merge([
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $template->customer_id,
        'project_id' => $template->project_id,
    ], $overrides);
}

/** One posted particulars row, in the shape the component submits. */
function portalJobOrderLine(array $overrides = []): array
{
    return array_merge([
        'id' => null,
        'item_id' => null,
        'item' => 'Site Supervision',
        'description' => '3 hours on site',
        'quantity' => 3,
        'unit_cost_display' => '1,200.00',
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

test('displays index view with jon orders', function () {
    $orders = SalesOrder::factory()
        ->count(5)
        ->create(['category' => 'service']);

    $response = $this->get(route('portal.job-orders.index'));

    //make sure the route is correct
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.job-orders.index') //Make sure the file is located correctly
        ->assertViewHas('orders');
});

test('a job order persists to the same tables as a sales order', function () {
    $item = ServiceItem::factory()->create(['amount' => 1200, 'duration' => 3]);

    $this->post(route('portal.job-orders.store'), array_merge(portalJobOrderDocument(), [
        'item_group' => [portalJobOrderLine([
            'item_id' => $item->id,
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    $this->assertSame('service', $order->category);

    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'item' => 'Site Supervision',
        'unit_cost' => 1200.00,
        'amount' => 3600.00,
        'item_id' => $item->id,
    ]);

    $this->assertEquals(3600.00, $order->amount);
});

test('a job order total is derived from its lines, not from a posted total', function () {
    $item = ServiceItem::factory()->create(['amount' => 1200, 'duration' => 3]);

    $this->post(route('portal.job-orders.store'), array_merge(portalJobOrderDocument(), [
        'total_amount' => 999999,   // must not be trusted
        'item_group' => [portalJobOrderLine([
            'item_id' => $item->id,
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    $this->assertEquals(3600.00, $order->amount);
});

test('a fractional quantity on a job order is not truncated', function () {
    $item = ServiceItem::factory()->create(['amount' => 100, 'duration' => 2.5]);

    $this->post(route('portal.job-orders.store'), array_merge(portalJobOrderDocument(), [
        'item_group' => [portalJobOrderLine([
            'item_id' => $item->id,
            'item' => 'Half day supervision',
            'description' => '2.5 hours',
            'quantity' => 2.5,
            'unit_cost_display' => '100.00',
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    // The old OrderComponent used intval(), which turned 2.5 into 2 and stored
    // 200. The Job Order Knockout view model had the same defect.
    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'qty' => 2.5,
        'amount' => 250.00,
    ]);

    $this->assertEquals(250.00, $order->amount);
});

test('saving a job order twice does not duplicate its lines', function () {
    $item = ServiceItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $payload = array_merge(portalJobOrderDocument(), [
        'item_group' => [portalJobOrderLine([
            'item_id' => $item->id,
            'item' => 'Repeatable line',
            'description' => 'desc',
            'quantity' => 1,
            'unit_cost_display' => '100.00',
            'breakdowns' => [['id' => null, 'description' => 'part one', 'qty' => 1]],
        ])],
    ]);

    $this->post(route('portal.job-orders.store'), $payload);
    $order = SalesOrder::latest('id')->first();

    $line = $order->salesOrderItems()->first();
    $payload['item_group'][0]['id'] = $line->id;
    $payload['item_group'][0]['breakdowns'][0]['id'] = $line->itemBreakdowns()->first()->id;

    $this->put(route('portal.job-orders.update', encrypt($order->code)), $payload);
    $this->put(route('portal.job-orders.update', encrypt($order->code)), $payload);

    $this->assertCount(1, $order->refresh()->salesOrderItems);
    $this->assertCount(1, $order->salesOrderItems()->first()->itemBreakdowns);
    $this->assertDatabaseCount('order_item_breakdowns', 1);
});

test('removing a line from a job order payload leaves another order alone', function () {
    $item = ServiceItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $order = SalesOrder::factory()->create(['category' => 'service']);
    $kept = $order->salesOrderItems()->create([
        'item' => 'Kept', 'description' => 'k',
        'qty' => 1, 'unit_cost' => 100, 'amount' => 100, 'item_id' => $item->id,
    ]);
    $order->salesOrderItems()->create([
        'item' => 'To be removed', 'description' => 'x',
        'qty' => 1, 'unit_cost' => 100, 'amount' => 100, 'item_id' => $item->id,
    ]);

    // Deliberately the OTHER category. The tables are shared, so a prune that
    // forgot its owner filter would take a Sales Order's line with it, and that
    // is only visible from here.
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

    // The payload cannot be empty: OrderStoreRequest declares item_group with
    // min:1, which is what keeps pruneLines()'s "prune everything" branch
    // unreachable. This is the nearest reachable shape.
    $this->put(route('portal.job-orders.update', encrypt($order->code)), [
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $order->customer_id,
        'project_id' => $order->project_id,
        'item_group' => [portalJobOrderLine([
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

    // The Sales Order's line survives this Job Order's prune, and is still LIVE.
    // This is the assertion the owner filter is load-bearing for, on shared tables.
    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $other->id, 'item' => 'Untouched', 'deleted_at' => null,
    ]);

    // And the count is unchanged -- the pre-request WITH-TRASHED literal first, so
    // a soft delete cannot hide behind the SoftDeletes scope; the scoped count
    // second, so a hard delete cannot hide behind the withTrashed() one.
    $this->assertSame(
        $otherLinesBefore,
        SalesOrderItem::withTrashed()->where('sales_order_id', $other->id)->count()
    );
    $this->assertSame($otherLinesBefore, $other->salesOrderItems()->count());
    $this->assertFalse($otherLine->fresh()->trashed());
});

test('removing a job order line soft deletes its breakdowns', function () {
    $item = ServiceItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $order = SalesOrder::factory()->create(['category' => 'service']);
    $kept = $order->salesOrderItems()->create([
        'item' => 'Kept', 'description' => 'k',
        'qty' => 1, 'unit_cost' => 100, 'amount' => 100, 'item_id' => $item->id,
    ]);
    $doomed = $order->salesOrderItems()->create([
        'item' => 'Has breakdowns', 'description' => 'x',
        'qty' => 2, 'unit_cost' => 100, 'amount' => 200, 'item_id' => $item->id,
    ]);
    $breakdown = $doomed->itemBreakdowns()->create(['description' => 'chunk', 'qty' => '2']);

    $this->put(route('portal.job-orders.update', encrypt($order->code)), [
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $order->customer_id,
        'project_id' => $order->project_id,
        'item_group' => [portalJobOrderLine([
            'id' => $kept->id,
            'item_id' => $item->id,
            'item' => 'Kept',
            'description' => 'k',
            'quantity' => 1,
            'unit_cost_display' => '100.00',
        ])],
    ]);

    $this->assertSoftDeleted('sales_order_items', ['id' => $doomed->id]);
    $this->assertSoftDeleted('order_item_breakdowns', ['id' => $breakdown->id]);
});

test('a job order status flag is not duplicated when the status does not change', function () {
    $item = ServiceItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $payload = array_merge(portalJobOrderDocument(), [
        'item_group' => [portalJobOrderLine([
            'item_id' => $item->id, 'item' => 'Line', 'description' => 'd',
            'quantity' => 1, 'unit_cost_display' => '100.00',
        ])],
    ]);

    $this->post(route('portal.job-orders.store'), $payload);
    $order = SalesOrder::latest('id')->first();

    $this->assertCount(1, $order->statusFlags);

    $payload['item_group'][0]['id'] = $order->salesOrderItems()->first()->id;

    $this->put(route('portal.job-orders.update', encrypt($order->code)), $payload);
    $this->put(route('portal.job-orders.update', encrypt($order->code)), $payload);

    $this->assertCount(1, $order->refresh()->statusFlags);
});

test('stores the job orders', function () {
    $item = ServiceItem::factory()->create(['amount' => 100, 'duration' => 1]);
    $document = portalJobOrderDocument();

    $this->post(route('portal.job-orders.store'), array_merge($document, [
        'item_group' => [portalJobOrderLine([
            'item_id' => $item->id,
            'item' => 'Steel fabrication',
            'description' => 'Fabricate on site',
            'quantity' => 2,
            'unit_cost_display' => '750.00',
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    //assert that it gets the latest data first
    $this->assertDatabaseHas('sales_orders', ['code' => $order->code]);

    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'item' => 'Steel fabrication',
        'qty' => 2,
        'unit_cost' => 750.00,
        'amount' => 1500.00,
    ]);
});

test('updates the job order', function () {
    $item = ServiceItem::factory()->create(['amount' => 100, 'duration' => 1]);

    $order = SalesOrder::factory()->create(['category' => 'service']);

    $response = $this->put(route('portal.job-orders.update', encrypt($order->code)), [
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $order->customer_id,
        'project_id' => $order->project_id,
        'item_group' => [portalJobOrderLine([
            'item_id' => $item->id,
            'item' => 'Edited service',
            'description' => 'edited',
            'quantity' => 4,
            'unit_cost_display' => '250.00',
        ])],
    ]);

    $this->assertDatabaseHas('sales_orders', ['id' => $order->id]);
    $this->assertEquals(1000.00, $order->refresh()->amount);

    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'item' => 'Edited service',
        'qty' => 4,
        'amount' => 1000.00,
    ]);

    //$response->assertRedirect(route('portal.job-orders.show',encrypt($order->code)));
    $response
        ->assertRedirect()
        ->assertSessionHas('success', 'Job Order entry updated!');
});

test('soft deletes the job order', function () {
    $order = SalesOrder::factory()->create(['category' => 'service']);

    $response = $this->delete(route('portal.job-orders.destroy', $order));

    $response->assertRedirect(route('portal.job-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);
});

test('restore the job order', function () {
    $order = SalesOrder::factory()->create(['category' => 'service']);

    $response = $this->delete(route('portal.job-orders.destroy', $order));

    $response->assertRedirect(route('portal.job-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.job-orders.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.job-orders.archives');

    $response = $this->get(route('portal.job-orders.restore', $order->id));

    $response->assertRedirect(route('portal.job-orders.archives'));

    //This is for normal delete
    $this->assertDatabaseHas('sales_orders', ['id' => $order->id, 'deleted_at' => null]);
});

test('force deletes the job order', function () {
    $order = SalesOrder::factory()->create(['category' => 'service']);

    $response = $this->delete(route('portal.job-orders.destroy', $order));

    $response->assertRedirect(route('portal.job-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.job-orders.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.job-orders.archives');

    $response = $this->delete(route('portal.job-orders.forceDelete', $order->id));

    $response->assertRedirect(route('portal.job-orders.archives'));

    //This is for normal delete
    $this->assertModelMissing($order);
});

test('upload main file on job order', function () {
    // Create a test file
    //$file = File::create('test.pdf', 100, 'application/pdf');
    $order = SalesOrder::factory()
        ->create(['category' => 'service']);

    // Create a file upload object
    $fileFactory = new FileFactory();

    //$fileUpload = $fileFactory->create($file->getPathname(), $file->getClientOriginalName(), $file->getClientMimeType(), $file->getSize(), null, true);
    $pdfFile = $fileFactory->create('test.pdf', 100, 'application/pdf');

    $data = [
        'entity_upload_file' => $pdfFile,
    ];

    $response = $this->post(route('portal.job-orders.upload', encrypt($order->code)), $data);

    //should be app/job-orders?
    expect(storage_path('app/sales-orders/'.$order->organization->code.'/'.$order->attachments()->first()->name))->toBeFile();
    //$response->assertRedirect(route('portal.sales-orders.show',encrypt($order->code)));
});
