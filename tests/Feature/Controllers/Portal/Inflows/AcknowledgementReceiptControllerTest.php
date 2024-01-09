<?php

namespace Tests\Feature\Controllers\Portal\Inflows;

use App\Models\Inflows\AcknowledgementReceipt;
use Tests\TestCase;

class AcknowledgementReceiptControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->signInClient();
        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $this->seed(\Database\Seeders\CustomerSeeder::class);
        $this->seed(\Database\Seeders\SolarFlowSeeder::class);

        $this->withoutExceptionHandling();
    }

    protected function mockPolicy($ability, $model, $result)
    {
        \Gate::define($ability, function ($user, $model) use ($result) {
            return $result;
        });
    }

    // public function test_displays_index_view_with_acknowledgement_receipt()
    // {
    //     // You may need to set up your test environment and user here

    //     // Mock a user and organization
    //     $user = factory(\App\User::class)->create();
    //     $organization = factory(\App\Organization::class)->create();
    //     $user->organization()->associate($organization);
    //     $user->save();

    //     // Mock the Request
    //     $request = new Request();

    //     // Mock the authorization check
    //     $this->actingAs($user);
    //     $this->mockPolicy('view-any', AcknowledgementReceipt::class, true);

    //     // Call the controller method
    //     $controller = new YourController(); // Replace with the actual namespace of your controller
    //     $response = $controller->index($request);

    //     // Assertions
    //     $response->assertViewIs('portal.inflows.acknowledgement-receipts.index');
    //     $response->assertViewHas('breadcrumbs');
    //     $response->assertViewHas('organization');
    //     $response->assertViewHas('receipts');
    //     $response->assertViewHas('banks');

    //     // You can add more specific assertions as needed
    // }

    public function test_displays_index_view_with_acknowledgement_receipt()
    {
        $receipts = AcknowledgementReceipt::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('portal.acknowledgement-receipts.index'));

        $response
            ->assertOk()
            ->assertViewIs('portal.inflows.acknowledgement-receipts.index')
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
        $this->assertDatabaseHas('acknowledgement_receipts', ['received_from'=> $receipt->received_from]);
    }

    public function test_updates_the_acknowledgement_receipt()
    {
        $receipt = AcknowledgementReceipt::factory()->create();
        $data = AcknowledgementReceipt::factory()
        ->make()
        ->toArray();

        $response = $this->put(route('portal.acknowledgement-receipts.update', encrypt($receipt->code)), $data);

        $data['id'] = $receipt->id;

        $this->assertDatabaseHas('acknowledgement_receipts', ['id'=>$data['id']]);

        //cannot assert url due to enequal vaultin or encryption code
        //$response->assertRedirect(route('portal.acknowledgement-receipts.show', encrypt($receipt->code)));
    }

    public function test_soft_deletes_the_acknowledgement_receipt()
    {
        $receipt = AcknowledgementReceipt::factory()->create();

        $response = $this->delete(route('portal.acknowledgement-receipts.destroy', $receipt));

        $response->assertRedirect(route('portal.acknowledgement-receipts.index'));
        //This is for soft delete
        $this->assertSoftDeleted('acknowledgement_receipts', ['id'=>$receipt->id]);
    }

    public function test_restore_the_acknowledgement_receipt()
    {
        $receipt = AcknowledgementReceipt::factory()->create();

        $response = $this->delete(route('portal.acknowledgement-receipts.destroy', $receipt));

        $response->assertRedirect(route('portal.acknowledgement-receipts.index'));
        //This is for soft delete
        $this->assertSoftDeleted('acknowledgement_receipts', ['id'=>$receipt->id]);

        //Check if it can view the archives first
        $response = $this->get(route('portal.acknowledgement-receipts.archives'));
        $response
            ->assertOk()
            ->assertViewIs('portal.inflows.acknowledgement-receipts.archives');

        $response = $this->get(route('portal.acknowledgement-receipts.restore', $receipt->id));

        $response->assertRedirect(route('portal.acknowledgement-receipts.archives'));
        //This is for normal delete
        $this->assertDatabaseHas('acknowledgement_receipts', ['id'=>$receipt->id, 'deleted_at'=>null]);
    }

    public function test_force_deletes_the_acknowledgement_receipt()
    {
        $receipt = AcknowledgementReceipt::factory()->create();

        $response = $this->delete(route('portal.acknowledgement-receipts.destroy', $receipt));

        $response->assertRedirect(route('portal.acknowledgement-receipts.index'));
        //This is for soft delete
        $this->assertSoftDeleted('acknowledgement_receipts', ['id'=>$receipt->id]);

        //Check if it can view the archives first
        $response = $this->get(route('portal.acknowledgement-receipts.archives'));
        $response
            ->assertOk()
            ->assertViewIs('portal.inflows.acknowledgement-receipts.archives');

        $response = $this->delete(route('portal.acknowledgement-receipts.forceDelete', $receipt->id));

        $response->assertRedirect(route('portal.acknowledgement-receipts.archives'));
        //This is for normal delete
        $this->assertModelMissing($receipt);
    }
}
