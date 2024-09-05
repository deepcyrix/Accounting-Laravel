<?php

use App\Models\Organization;
use App\Models\Platform;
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

it('gets organizations list', function () {
    $organizations = Organization::factory()
        ->count(5)
        ->create();

    $response = $this->getJson(route('api.organizations.index'));

    $response->assertOk()->assertSee($organizations[0]->name);
});

it('stores the organization', function () {
    $data = Organization::factory()
        ->make()
        ->toArray();

    $response = $this->postJson(route('api.organizations.store'), $data);

    $this->assertDatabaseHas('organizations', $data);

    $response->assertStatus(201)->assertJsonFragment($data);
});

it('updates the organization', function () {
    $organization = Organization::factory()->create();

    $platform = Platform::factory()->create();

    $data = [
        'name' => $this->faker->name,
        'platform_id' => $platform->id,
    ];

    $response = $this->putJson(
        route('api.organizations.update', $organization),
        $data
    );

    $data['id'] = $organization->id;

    $this->assertDatabaseHas('organizations', $data);

    $response->assertOk()->assertJsonFragment($data);
});

it('deletes the organization', function () {
    $organization = Organization::factory()->create();

    $response = $this->deleteJson(
        route('api.organizations.destroy', $organization)
    );

    $this->assertModelMissing($organization);

    $response->assertNoContent();
});
