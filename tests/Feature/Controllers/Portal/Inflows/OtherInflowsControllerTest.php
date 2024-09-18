<?php

use App\Models\Inflows\OtherInflow;
use Illuminate\Http\Testing\File;

beforeEach(function () {
    // $this->actingAs(
    //     so::factory()->create(['email' => 'admin@admin.com'])
    // );
    $this->signInClient();
    $this->seed(\Database\Seeders\ProjectSeeder::class);
    $this->seed(\Database\Seeders\CustomerSeeder::class);
    $this->seed(\Database\Seeders\SolarFlowSeeder::class);
    $this->withoutExceptionHandling();
});

test('displays index view with other inflow', function () {
    $otherinflows = OtherInflow::factory()
        ->count(5)
        ->create();

    $response = $this->get(route('portal.other-inflows.index'));

    //make sure the route is correct
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.other-inflows.index') //Make sure the file is located correctly
        ->assertViewHas('otherinflows');
});

test('stores the other inflow', function () {
    $frequency = $this->faker->randomElement(['onetime', 'daily', 'weekly', 'monthly', 'quarterly', 'yearly']);
    if ($frequency == 'onetime') {
        $expected_date = $this->faker->date;
        $range_date = null;
    } else {
        $startDate = $this->faker->dateTimeBetween('-1 month', 'now');
        $endDate = $this->faker->dateTimeBetween($startDate, '+1 month');
        $arr = [$startDate->format('m/d/Y'), $endDate->format('m/d/Y')];
        $range_date = implode(' - ', $arr);
    }

    $data = OtherInflow::factory()
        ->make([
            'frequency' => $frequency,
            'range_date' => $range_date,
            'start_date' => null,
            'end_date' => null,
        ]) //needs improvement on other frequency
        ->toArray();
    $response = $this->post(route('portal.other-inflows.store'), $data);

    $ot = OtherInflow::latest('id')->first();

    //assert that it gets the latest data first
    $this->assertDatabaseHas('other_inflows', ['code' => $ot->code]);
});

test('updates the other inflow', function () {
    $ot = OtherInflow::factory()->create();
    $data = OtherInflow::factory()
        ->make([
            'start_date' => null,
            'end_date' => null,
        ])
        ->toArray();

    $response = $this->put(route('portal.other-inflows.update', encrypt($ot->code)), $data);

    $data['id'] = $ot->id;

    $this->assertDatabaseHas('other_inflows', ['id' => $data['id']]);

    //cannot assert url due to enequal vaultin or encryption code
    //$response->assertRedirect(route('portal.acknowledgement-receipts.show', encrypt($receipt->code)));
});

test('soft deletes the other inflows', function () {
    $ot = OtherInflow::factory()->create();

    $response = $this->delete(route('portal.other-inflows.destroy', $ot));

    $response->assertRedirect(route('portal.other-inflows.index'));

    //This is for soft delete
    $this->assertSoftDeleted('other_inflows', ['id' => $ot->id]);
});

test('restore the other inflow', function () {
    $ot = OtherInflow::factory()->create();

    $response = $this->delete(route('portal.other-inflows.destroy', $ot));

    $response->assertRedirect(route('portal.other-inflows.index'));

    //This is for soft delete
    $this->assertSoftDeleted('other_inflows', ['id' => $ot->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.other-inflows.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.other-inflows.archives');

    $response = $this->get(route('portal.other-inflows.restore', $ot->id));

    $response->assertRedirect(route('portal.other-inflows.archives'));

    //This is for normal delete
    $this->assertDatabaseHas('other_inflows', ['id' => $ot->id, 'deleted_at' => null]);
});

test('force deletes the other inflow', function () {
    $ot = OtherInflow::factory()->create();

    $response = $this->delete(route('portal.other-inflows.destroy', $ot));

    $response->assertRedirect(route('portal.other-inflows.index'));

    //This is for soft delete
    $this->assertSoftDeleted('other_inflows', ['id' => $ot->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.other-inflows.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.other-inflows.archives');

    $response = $this->delete(route('portal.other-inflows.forceDelete', $ot->id));

    $response->assertRedirect(route('portal.other-inflows.archives'));

    //This is for normal delete
    $this->assertModelMissing($ot);
});
