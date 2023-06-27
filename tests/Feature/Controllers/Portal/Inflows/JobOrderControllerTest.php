<?php

namespace Tests\Feature\Controllers\Portal\Inflows;

use App\Models\Inflows\SalesOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;
use Tests\TestCase;

class JobOrderControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // $this->actingAs(
        //     so::factory()->create(['email' => 'admin@admin.com'])
        // );

        $this->signInClient();
        $this->seed(\Database\Seeders\CustomerSeeder::class);
        $this->seed(\Database\Seeders\SolarFlowSeeder::class);

        $this->withoutExceptionHandling();
    }

    public function test_displays_index_view_with_jon_orders()
    {
        $jobOrders = SalesOrder::factory()
            ->count(5)
            ->create(['category' => 'service']);


        $response = $this->get(route('portal.job-orders.index')); //make sure the route is correct

        $response
            ->assertOk()
            ->assertViewIs('portal.inflows.job-orders.index') //Make sure the file is located correctly
            ->assertViewHas('jobOrders');
    }

    public function test_stores_the_job_orders()
    {
        $qty = $this->faker->randomNumber(2);
        $unit_cost = $this->faker->randomNumber(5);
        $amount = $unit_cost * $qty;

        //job order item one array
        $so_lines = [[
            'item' => $this->faker->text(5),
            'description' => $this->faker->text(10),
            'quantity' => $qty,
            'unit_cost' => $unit_cost,
            'subtotal' => $amount
        ]];

        $data = SalesOrder::factory()
            ->make([
                'category' => 'service',
                'total_amount' => $amount,
                'so_lines' => json_encode($so_lines),
                'status'=> $this->faker->randomElement(['draft','sent'])
            ])
            ->toArray();

        $response = $this->post(route('portal.job-orders.store'), $data);

        $so = SalesOrder::latest('id')->first();
        //assert that it gets the latest data first
        $this->assertDatabaseHas('sales_orders',['code'=> $so->code]);

    }

    public function test_updates_the_job_order()
    {
        $so = SalesOrder::factory()->create(['category' => 'service']);
        $qty = $this->faker->randomNumber(2);
        $unit_cost = $this->faker->randomNumber(5);
        $amount = $unit_cost * $qty;

        $so_lines = [[
            'item' => $this->faker->text(5),
            'description' => $this->faker->text(10),
            'quantity' => $qty,
            'unit_cost' => $unit_cost,
            'subtotal' => $amount
        ]];

        $data = [
            'date' => $this->faker->date,
            'total_amount' => $amount,
            'customer_id' => $this->faker->numberBetween(1, 5),
            'so_lines' => json_encode($so_lines),
            'status'=> $this->faker->randomElement(['draft','sent'])
        ];

        $response = $this->put(route('portal.job-orders.update', vaultin($so->code)), $data);

        $data['id'] = $so->id;

        $this->assertDatabaseHas('sales_orders', ['id'=> $data['id']]);

        //$response->assertRedirect(route('portal.job-orders.show',vaultin($so->code)));
        $response
            ->assertRedirect()
            ->assertSessionHas('success', 'Job Order entry updated!');
    }

    public function test_soft_deletes_the_job_order()
    {
        $so = SalesOrder::factory()->create(['category' => 'service']);

        $response = $this->delete(route('portal.job-orders.destroy', $so));

        $response->assertRedirect(route('portal.job-orders.index'));
        //This is for soft delete
        $this->assertSoftDeleted('sales_orders',['id'=>$so->id]);
    }

    public function test_restore_the_job_order()
    {
        $so = SalesOrder::factory()->create(['category' => 'service']);

        $response = $this->delete(route('portal.job-orders.destroy', $so));

        $response->assertRedirect(route('portal.job-orders.index'));
        //This is for soft delete
        $this->assertSoftDeleted('sales_orders',['id'=>$so->id]);

        //Check if it can view the archives first
        $response = $this->get(route('portal.job-orders.archives'));
        $response
            ->assertOk()
            ->assertViewIs('portal.inflows.job-orders.archives');

        $response = $this->get(route('portal.job-orders.restore',$so->id));

        $response->assertRedirect(route('portal.job-orders.archives'));
        //This is for normal delete
        $this->assertDatabaseHas('sales_orders',['id'=>$so->id, 'deleted_at'=>null]);
    }

    public function test_force_deletes_the_job_order()
    {
        $so = SalesOrder::factory()->create(['category' => 'service']);

        $response = $this->delete(route('portal.job-orders.destroy', $so));

        $response->assertRedirect(route('portal.job-orders.index'));
        //This is for soft delete
        $this->assertSoftDeleted('sales_orders',['id'=>$so->id]);

        //Check if it can view the archives first
        $response = $this->get(route('portal.job-orders.archives'));
        $response
            ->assertOk()
            ->assertViewIs('portal.inflows.job-orders.archives');

        $response = $this->delete(route('portal.job-orders.forceDelete',$so->id));

        $response->assertRedirect(route('portal.job-orders.archives'));
        //This is for normal delete
        $this->assertModelMissing($so);
    }

    public function test_upload_main_file_on_job_order()
    {
        // Create a test file
        //$file = File::create('test.pdf', 100, 'application/pdf');
        $so = SalesOrder::factory()
            ->create(['category' => 'service']);

        // Create a file upload object
        $fileFactory = new FileFactory();
        //$fileUpload = $fileFactory->create($file->getPathname(), $file->getClientOriginalName(), $file->getClientMimeType(), $file->getSize(), null, true);
        $pdfFile = $fileFactory->create('test.pdf', 100, 'application/pdf');

        $data = [
            'entity_upload_file' => $pdfFile
        ];

        $response = $this->post(route('portal.job-orders.upload',vaultin($so->code)), $data);
        //should be app/job-orders?
        $this->assertFileExists(storage_path('app/sales-orders/'. $so->organization->code .'/'. $so->attachments()->first()->name));
        //$response->assertRedirect(route('portal.sales-orders.show',vaultin($so->code)));
    }

}
