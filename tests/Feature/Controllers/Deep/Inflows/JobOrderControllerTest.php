<?php

use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;

/*
|--------------------------------------------------------------------------
| Native particulars payload
|--------------------------------------------------------------------------
| The store and update tests below used to post `so_lines => json_encode(...)`
| with a browser-authored total_amount and a browser-multiplied per-line
| subtotal. Both write paths now read the NATIVE array the particulars pages
| post -- item_group[N][id|item_id|item|description|quantity|unit_cost_display]
| and item_group[N][breakdowns][J][id|description|qty] -- and derive the money
| server-side, so neither removed key is part of any contract any more.
|
| The scalar document fields are now in the payload too. OrderStoreRequest
| requires date, status and customer_id (they back NOT NULL columns on
| sales_orders), and BaseOrderController::store dereferences $order->project
| unguarded, so project_id has to be there as well. Without them a POST is
| rejected before it reaches a line item, and the test fails on the wrong field.
|
| The catalog rows are ServiceItem, not ProductItem: OrderCatalog maps
| 'job-orders' to service_items, and OrderStoreRequest::catalogTable() scopes the
| item_id exists rule to whichever table the module draws from.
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
function deepJobOrderDocument(array $overrides = []): array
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
function deepJobOrderLine(array $overrides = []): array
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
    $this->signIn();
    $this->seed(\Database\Seeders\CustomerSeeder::class);

    $this->withoutExceptionHandling();
});

test('displays index view with jon orders', function () {
    $orders = SalesOrder::factory()
        ->count(5)
        ->create(['category' => 'service']);

    $response = $this->get(route('deep.job-orders.index'));

    //make sure the route is correct
    $response
        ->assertOk()
        ->assertViewIs('deep.inflows.job-orders.index') //Make sure the file is located correctly
        ->assertViewHas('orders');
});

test('stores the job orders', function () {
    $item = ServiceItem::factory()->create(['amount' => 1200, 'duration' => 3]);

    $response = $this->post(route('deep.job-orders.store'), array_merge(deepJobOrderDocument(), [
        'item_group' => [deepJobOrderLine([
            'item_id' => $item->id,
            'item' => 'Site Supervision',
            'description' => '3 hours on site',
            'quantity' => 3,
            'unit_cost_display' => '1,200.00',
        ])],
    ]));

    $order = SalesOrder::latest('id')->first();

    //assert that it gets the latest data first
    $this->assertDatabaseHas('sales_orders', ['code' => $order->code]);

    // A Job Order's particulars land in the shared sales_order_items table,
    // which is the premise the consolidation rests on.
    $this->assertDatabaseHas('sales_order_items', [
        'sales_order_id' => $order->id,
        'item' => 'Site Supervision',
        'qty' => 3,
        'unit_cost' => 1200.00,
        'amount' => 3600.00,
        'item_id' => $item->id,
    ]);

    $this->assertEquals(3600.00, $order->amount);
});

test('updates the job order', function () {
    $item = ServiceItem::factory()->create(['amount' => 250, 'duration' => 1]);

    $order = SalesOrder::factory()->create(['category' => 'service']);

    $response = $this->put(route('deep.job-orders.update', encrypt($order->code)), [
        'date' => now()->toDateString(),
        'status' => 'draft',
        'customer_id' => $order->customer_id,
        'project_id' => $order->project_id,
        'item_group' => [deepJobOrderLine([
            'item_id' => $item->id,
            'item' => 'Edited service',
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
        'item' => 'Edited service',
        'qty' => 4,
        'amount' => 1000.00,
    ]);

    //$response->assertRedirect(route('deep.job-orders.show',encrypt($order->code)));
    $response
        ->assertRedirect()
        ->assertSessionHas('success', 'Job Order entry updated!');
});

test('soft deletes the job order', function () {
    $order = SalesOrder::factory()->create(['category' => 'service']);

    $response = $this->delete(route('deep.job-orders.destroy', $order));

    $response->assertRedirect(route('deep.job-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);
});

test('restore the job order', function () {
    $order = SalesOrder::factory()->create(['category' => 'service']);

    $response = $this->delete(route('deep.job-orders.destroy', $order));

    $response->assertRedirect(route('deep.job-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('deep.job-orders.archives'));
    $response
        ->assertOk()
        ->assertViewIs('deep.inflows.job-orders.archives');

    $response = $this->get(route('deep.job-orders.restore', $order->id));

    $response->assertRedirect(route('deep.job-orders.archives'));

    //This is for normal delete
    $this->assertDatabaseHas('sales_orders', ['id' => $order->id, 'deleted_at' => null]);
});

test('force deletes the job order', function () {
    $order = SalesOrder::factory()->create(['category' => 'service']);

    $response = $this->delete(route('deep.job-orders.destroy', $order));

    $response->assertRedirect(route('deep.job-orders.index'));

    //This is for soft delete
    $this->assertSoftDeleted('sales_orders', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('deep.job-orders.archives'));
    $response
        ->assertOk()
        ->assertViewIs('deep.inflows.job-orders.archives');

    $response = $this->delete(route('deep.job-orders.forceDelete', $order->id));

    $response->assertRedirect(route('deep.job-orders.archives'));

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

    $response = $this->post(route('deep.job-orders.upload', encrypt($order->code)), $data);

    //should be app/job-orders?
    expect(storage_path('app/sales-orders/'.$order->organization->code.'/'.$order->attachments()->first()->name))->toBeFile();
    //$response->assertRedirect(route('deep.sales-orders.show',encrypt($order->code)));
});
