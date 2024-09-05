<?php

use App\Models\Perspective;
use App\Models\User;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);
uses(\Illuminate\Foundation\Testing\WithFaker::class);

beforeEach(function () {
    $this->actingAs(
        User::factory()->create(['email' => 'admin@admin.com'])
    );

    $this->seed(\Database\Seeders\PermissionsSeeder::class);

    $this->withoutExceptionHandling();
});

it('displays index view with perspectives', function () {
    $perspectives = Perspective::factory()
        ->count(5)
        ->create();

    $response = $this->get(route('perspectives.index'));

    $response
        ->assertOk()
        ->assertViewIs('app.perspectives.index')
        ->assertViewHas('perspectives');
});

it('displays create view for perspective', function () {
    $response = $this->get(route('perspectives.create'));

    $response->assertOk()->assertViewIs('app.perspectives.create');
});

it('stores the perspective', function () {
    $data = Perspective::factory()
        ->make()
        ->toArray();

    $response = $this->post(route('perspectives.store'), $data);

    $this->assertDatabaseHas('perspectives', $data);

    $perspective = Perspective::latest('id')->first();

    $response->assertRedirect(route('perspectives.edit', $perspective));
});

it('displays show view for perspective', function () {
    $perspective = Perspective::factory()->create();

    $response = $this->get(route('perspectives.show', $perspective));

    $response
        ->assertOk()
        ->assertViewIs('app.perspectives.show')
        ->assertViewHas('perspective');
});

it('displays edit view for perspective', function () {
    $perspective = Perspective::factory()->create();

    $response = $this->get(route('perspectives.edit', $perspective));

    $response
        ->assertOk()
        ->assertViewIs('app.perspectives.edit')
        ->assertViewHas('perspective');
});

it('updates the perspective', function () {
    $perspective = Perspective::factory()->create();

    $data = [
        'name' => $this->faker->name,
    ];

    $response = $this->put(
        route('perspectives.update', $perspective),
        $data
    );

    $data['id'] = $perspective->id;

    $this->assertDatabaseHas('perspectives', $data);

    $response->assertRedirect(route('perspectives.edit', $perspective));
});

it('deletes the perspective', function () {
    $perspective = Perspective::factory()->create();

    $response = $this->delete(route('perspectives.destroy', $perspective));

    $response->assertRedirect(route('perspectives.index'));

    $this->assertModelMissing($perspective);
});
