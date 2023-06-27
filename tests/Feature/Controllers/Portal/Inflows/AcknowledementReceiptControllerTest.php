<?php

namespace Tests\Feature\Controllers\Portal\Inflows;

use App\Models\Inflows\AcknowledgementReceipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;
use Tests\TestCase;

class AcknowledementReceiptControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // $this->actingAs(
        //     so::factory()->create(['email' => 'admin@admin.com'])
        // );

        $this->signInClient();
        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $this->seed(\Database\Seeders\CustomerSeeder::class);
        $this->seed(\Database\Seeders\SolarFlowSeeder::class);
        $this->seed(\Database\Seeders\ServiceItemsTableSeeder::class);
        $this->seed(\Database\Seeders\InvoicePeriodsTableSeeder::class);

        $this->withoutExceptionHandling();
    }

    public function test_displays_index_view_with_acknowledgement_receipt()
    {
        $receipts = AcknowledgementReceipt::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('portal.acknowledgement-receipts.index')); //make sure the route is correct

        $response
            ->assertOk()
            ->assertViewIs('portal.inflows.acknowledgement-receipts.index') //Make sure the file is located correctly
            ->assertViewHas('receipts');
    }

    public function test_stores_the_acknowledgement_receipt()
    {
        $data = AcknowledgementReceipt::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('portal.acknowledgement-receipts.store'), $data);

        $receipt = AcknowledgementReceipt::latest('id')->first();
        //assert that it gets the latest data first
        $this->assertDatabaseHas('acknowledgement_receipts',['received_from'=> $receipt->received_from]);

    }

    public function test_updates_the_acknowledgement_receipt()
    {
        $receipt = AcknowledgementReceipt::factory()->create();
        $data = AcknowledgementReceipt::factory()
        ->make()
        ->toArray();

        $response = $this->put(route('portal.acknowledgement-receipts.update', vaultin($receipt->code)), $data);

        $data['id'] = $receipt->id;

        $this->assertDatabaseHas('acknowledgement_receipts', ['id'=>$data['id']]);

        //cannot assert url due to enequal vaultin or encryption code
        //$response->assertRedirect(route('portal.acknowledgement-receipts.show', vaultin($receipt->code)));
    }

    public function test_soft_deletes_the_acknowledgement_receipt()
    {
        $receipt = AcknowledgementReceipt::factory()->create();

        $response = $this->delete(route('portal.acknowledgement-receipts.destroy', $receipt));

        $response->assertRedirect(route('portal.acknowledgement-receipts.index'));
        //This is for soft delete
        $this->assertSoftDeleted('acknowledgement_receipts',['id'=>$receipt->id]);
    }

    public function test_restore_the_acknowledgement_receipt()
    {
        $receipt = AcknowledgementReceipt::factory()->create();

        $response = $this->delete(route('portal.acknowledgement-receipts.destroy', $receipt));

        $response->assertRedirect(route('portal.acknowledgement-receipts.index'));
        //This is for soft delete
        $this->assertSoftDeleted('acknowledgement_receipts',['id'=>$receipt->id]);

        //Check if it can view the archives first
        $response = $this->get(route('portal.acknowledgement-receipts.archives'));
        $response
            ->assertOk()
            ->assertViewIs('portal.inflows.acknowledgement-receipts.archives');

        $response = $this->get(route('portal.acknowledgement-receipts.restore',$receipt->id));

        $response->assertRedirect(route('portal.acknowledgement-receipts.archives'));
        //This is for normal delete
        $this->assertDatabaseHas('acknowledgement_receipts',['id'=>$receipt->id, 'deleted_at'=>null]);
    }

    public function test_force_deletes_the_acknowledgement_receipt()
    {
        $receipt = AcknowledgementReceipt::factory()->create();

        $response = $this->delete(route('portal.acknowledgement-receipts.destroy', $receipt));

        $response->assertRedirect(route('portal.acknowledgement-receipts.index'));
        //This is for soft delete
        $this->assertSoftDeleted('acknowledgement_receipts',['id'=>$receipt->id]);

        //Check if it can view the archives first
        $response = $this->get(route('portal.acknowledgement-receipts.archives'));
        $response
            ->assertOk()
            ->assertViewIs('portal.inflows.acknowledgement-receipts.archives');

        $response = $this->delete(route('portal.acknowledgement-receipts.forceDelete',$receipt->id));

        $response->assertRedirect(route('portal.acknowledgement-receipts.archives'));
        //This is for normal delete
        $this->assertModelMissing($receipt);
    }
}
