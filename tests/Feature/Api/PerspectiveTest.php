<?php

use App\Models\Perspective;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);
uses(\Illuminate\Foundation\Testing\WithFaker::class);

beforeEach(function () {
    $user = User::factory()->create(['email' => 'admin@admin.com']);

    Sanctum::actingAs($user, [], 'web');

    $this->seed(\Database\Seeders\PermissionsSeeder::class);

    $this->withoutExceptionHandling();
});

it('gets perspectives list', function () {
    $perspectives = Perspective::factory()
        ->count(5)
        ->create();

    $response = $this->getJson(route('api.perspectives.index'));

    $response->assertOk()->assertSee($perspectives[0]->name);
});

it('stores the perspective', function () {
    $data = Perspective::factory()
        ->make()
        ->toArray();

    $response = $this->postJson(route('api.perspectives.store'), $data);

    $this->assertDatabaseHas('perspectives', $data);

    $response->assertStatus(201)->assertJsonFragment($data);
});

it('updates the perspective', function () {
    $perspective = Perspective::factory()->create();

    $data = [
        'name' => $this->faker->name,
    ];

    $response = $this->putJson(
        route('api.perspectives.update', $perspective),
        $data
    );

    $data['id'] = $perspective->id;

    $this->assertDatabaseHas('perspectives', $data);

    $response->assertOk()->assertJsonFragment($data);
});

it('deletes the perspective', function () {
    $perspective = Perspective::factory()->create();

    $response = $this->deleteJson(
        route('api.perspectives.destroy', $perspective)
    );

    $this->assertModelMissing($perspective);

    $response->assertNoContent();
});
