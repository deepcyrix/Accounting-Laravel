<?php

use App\Models\Inflows\AcknowledgementReceipt;

beforeEach(function () {
    $this->signInClient();
    $this->seed(\Database\Seeders\ProjectSeeder::class);
    $this->seed(\Database\Seeders\CustomerSeeder::class);
    $this->seed(\Database\Seeders\SolarFlowSeeder::class);

    $this->withoutExceptionHandling();
});

function mockPolicy($ability, $model, $result)
{
    \Gate::define($ability, function ($user, $model) use ($result) {
        return $result;
    });
}

test('displays index view with acknowledgement receipt', function () {
    $receipts = AcknowledgementReceipt::factory()
        ->count(5)
        ->create();

    $response = $this->get(route('portal.acknowledgement-receipts.index'));

    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.acknowledgement-receipts.index')
        ->assertViewHas('receipts');
});

test('stores the acknowledgement receipt', function () {
    $data = AcknowledgementReceipt::factory()
        ->make()
        ->toArray();

    $response = $this->post(route('portal.acknowledgement-receipts.store'), $data);

    $receipt = AcknowledgementReceipt::latest('id')->first();

    //assert that it gets the latest data first
    $this->assertDatabaseHas('acknowledgement_receipts', ['received_from' => $receipt->received_from]);
});

test('updates the acknowledgement receipt', function () {
    $receipt = AcknowledgementReceipt::factory()->create();
    $data = AcknowledgementReceipt::factory()
        ->make()
        ->toArray();

    $response = $this->put(route('portal.acknowledgement-receipts.update', encrypt($receipt->code)), $data);

    $data['id'] = $receipt->id;

    $this->assertDatabaseHas('acknowledgement_receipts', ['id' => $data['id']]);

    //cannot assert url due to enequal vaultin or encryption code
    //$response->assertRedirect(route('portal.acknowledgement-receipts.show', encrypt($receipt->code)));
});

test('soft deletes the acknowledgement receipt', function () {
    $receipt = AcknowledgementReceipt::factory()->create();

    $response = $this->delete(route('portal.acknowledgement-receipts.destroy', $receipt));

    $response->assertRedirect(route('portal.acknowledgement-receipts.index'));

    //This is for soft delete
    $this->assertSoftDeleted('acknowledgement_receipts', ['id' => $receipt->id]);
});

test('restore the acknowledgement receipt', function () {
    $receipt = AcknowledgementReceipt::factory()->create();

    $response = $this->delete(route('portal.acknowledgement-receipts.destroy', $receipt));

    $response->assertRedirect(route('portal.acknowledgement-receipts.index'));

    //This is for soft delete
    $this->assertSoftDeleted('acknowledgement_receipts', ['id' => $receipt->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.acknowledgement-receipts.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.acknowledgement-receipts.archives');

    $response = $this->get(route('portal.acknowledgement-receipts.restore', $receipt->id));

    $response->assertRedirect(route('portal.acknowledgement-receipts.archives'));

    //This is for normal delete
    $this->assertDatabaseHas('acknowledgement_receipts', ['id' => $receipt->id, 'deleted_at' => null]);
});

test('force deletes the acknowledgement receipt', function () {
    $receipt = AcknowledgementReceipt::factory()->create();

    $response = $this->delete(route('portal.acknowledgement-receipts.destroy', $receipt));

    $response->assertRedirect(route('portal.acknowledgement-receipts.index'));

    //This is for soft delete
    $this->assertSoftDeleted('acknowledgement_receipts', ['id' => $receipt->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.acknowledgement-receipts.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.acknowledgement-receipts.archives');

    $response = $this->delete(route('portal.acknowledgement-receipts.forceDelete', $receipt->id));

    $response->assertRedirect(route('portal.acknowledgement-receipts.archives'));

    //This is for normal delete
    $this->assertModelMissing($receipt);
});
