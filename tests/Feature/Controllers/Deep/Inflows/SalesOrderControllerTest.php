<?php

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;

/*
|--------------------------------------------------------------------------
| Native particulars payload
|--------------------------------------------------------------------------
| The store and update tests below used to post `so_lines => json_encode(...)`
| with a browser-authored total_amount and a browser-multiplied per-line
| subtotal. Both write paths now read the NATIVE array the four particulars
| pages post -- item_group[N][id|item_id|item|description|quantity|
| unit_cost_display] and item_group[N][breakdowns][J][id|description|qty] -- and
| derive the money server-side, so neither of the removed keys is part of any
| contract any more.
|
| The scalar document fields are now in the payload too. OrderStoreRequest
| requires date, status and customer_id (they back NOT NULL columns on
| sales_orders), and BaseOrderController::store dereferences $order->project
| unguarded, so project_id has to be there as well. Without them a POST is
| rejected before it reaches a line item, and the test fails on the wrong field.
|
| TWO PRE-EXISTING BLOCKERS, both out of this refactor's scope, mean none of
| this can be executed:
|   1. tests/Pest.php:15-17 binds Tests\TestCase only ->in('Feature'), so a
|      Feature test boots the app and dies at tests/TestCase.php:19 on the
|      sqlite connection.
|   2. There are no deep.sales-orders.* or deep.job-orders.* routes.
|      routes/deep.php registers only home, media-files, organization-* and
|      invitations, and resources/views/deep/inflows does not exist. Every
|      route() call in this file raises an exception before any assertion runs.
|
*/

/** The scalar document fields OrderStoreRequest requires, off a factory order. */
function deepSalesOrderDocument(array $overrides = []): array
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
function deepSalesOrderLine(array $overrides = []): array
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
    $this->signIn();
    $this->seed(\Database\Seeders\CustomerSeeder::class);

    $this->withoutExceptionHandling();
});

test('displays index view with sales orders', function () {
    $orders = SalesOrder::factory()
        ->count(5)
        ->create(['category' => 'sales']);

    $response = $this->get(route('deep.sales-orders.index'));

    //make sure the route is correct
    $response
        ->assertOk()
        ->assertViewIs('deep.inflows.sales-orders.index') //Make sure the file is located correctly
        ->assertViewHas('orders');
});

test('stores the sales orders', function () {
    $item = ProductItem::factory()->create(['amount' => 450.75, 'duration' => 2.5]);

    $response = $this->post(route('deep.sales-orders.store'), array_merge(deepSalesOrderDocument(), [
        'item_group' => [deepSalesOrderLine([
            'item_id' => $item->id,
            'item' => 'Steel Rebar 12mm',
            'description' => 'Grade 40 deformed bar',
            'quantity' => 2,
            'unit_cost_display' => '450.75',
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    //assert that it gets the latest data first
    $this->assertDatabaseHas('sales_orders', ['code' => $order->code]);

    // The particulars land in the shared line table, with the money derived.
    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'item' => 'Steel Rebar 12mm',
        'qty' => 2,
        'unit_cost' => 450.75,
        'amount' => 901.50,
        'item_id' => $item->id,
    ]);

    $this->assertEquals(901.50, $order->amount);
});

test('updates the sales order', function () {
    $item = ProductItem::factory()->create(['amount' => 250, 'duration' => 1]);

    $order = SalesOrder::factory()->create(['category' => 'sales']);

    $response = $this->put(route('deep.sales-orders.update', encrypt($order->code)), [
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $order->customer_id,
        'project_id' => $order->project_id,
        'item_group' => [deepSalesOrderLine([
            'item_id' => $item->id,
            'item' => 'Edited line',
            'description' => 'edited',
            'quantity' => 4,
            'unit_cost_display' => '250.00',
        ])],
    ]);

    $this->assertDatabaseHas('sales_orders', ['id' => $order->id]);

    // Derived from the line, not from anything the browser posted.
    $this->assertEquals(1000.00, $order->refresh()->amount);

    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'item' => 'Edited line',
        'qty' => 4,
        'amount' => 1000.00,
    ]);

    $response
        ->assertRedirect();

    $response->assertSessionHas('success', 'Sales Order entry updated!');
});

test('soft deletes the sales order', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);

    $response = $this->delete(route('deep.sales-orders.destroy', $order));

    $response->assertRedirect(route('deep.sales-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);
});

test('restore the sales order', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);

    $response = $this->delete(route('deep.sales-orders.destroy', $order));

    $response->assertRedirect(route('deep.sales-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('deep.sales-orders.archives'));
    $response
        ->assertOk()
        ->assertViewIs('deep.inflows.sales-orders.archives');

    $response = $this->get(route('deep.sales-orders.restore', $order->id));

    $response->assertRedirect(route('deep.sales-orders.archives'));

    //This is for normal delete
    $this->assertDatabaseHas('sales_orders', ['id' => $order->id, 'deleted_at' => null]);
});

test('force deletes the sales order', function () {
    $order = SalesOrder::factory()->create(['category' => 'sales']);

    $response = $this->delete(route('deep.sales-orders.destroy', $order));

    $response->assertRedirect(route('deep.sales-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('deep.sales-orders.archives'));
    $response
        ->assertOk()
        ->assertViewIs('deep.inflows.sales-orders.archives');

    $response = $this->delete(route('deep.sales-orders.forceDelete', $order->id));

    $response->assertRedirect(route('deep.sales-orders.archives'));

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

    $response = $this->post(route('deep.sales-orders.upload', encrypt($order->code)), $data);
    expect(storage_path('app/sales-orders/'.$order->organization->code.'/'.$order->attachments()->first()->name))->toBeFile();
    //$response->assertRedirect(route('deep.sales-orders.show',encrypt($order->code)));
});
