<?php

use App\Models\Organization;
use App\Models\Platform;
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

it('displays index view with organizations', function () {
    $organizations = Organization::factory()
        ->count(5)
        ->create();

    $response = $this->get(route('organizations.index'));

    $response
        ->assertOk()
        ->assertViewIs('app.organizations.index')
        ->assertViewHas('organizations');
});

it('displays create view for organization', function () {
    $response = $this->get(route('organizations.create'));

    $response->assertOk()->assertViewIs('app.organizations.create');
});

it('stores the organization', function () {
    $data = Organization::factory()
        ->make()
        ->toArray();

    $response = $this->post(route('organizations.store'), $data);

    $this->assertDatabaseHas('organizations', $data);

    $organization = Organization::latest('id')->first();

    $response->assertRedirect(route('organizations.edit', $organization));
});

it('displays show view for organization', function () {
    $organization = Organization::factory()->create();

    $response = $this->get(route('organizations.show', $organization));

    $response
        ->assertOk()
        ->assertViewIs('app.organizations.show')
        ->assertViewHas('organization');
});

it('displays edit view for organization', function () {
    $organization = Organization::factory()->create();

    $response = $this->get(route('organizations.edit', $organization));

    $response
        ->assertOk()
        ->assertViewIs('app.organizations.edit')
        ->assertViewHas('organization');
});

it('updates the organization', function () {
    $organization = Organization::factory()->create();

    $platform = Platform::factory()->create();

    $data = [
        'name' => $this->faker->name,
        'platform_id' => $platform->id,
    ];

    $response = $this->put(
        route('organizations.update', $organization),
        $data
    );

    $data['id'] = $organization->id;

    $this->assertDatabaseHas('organizations', $data);

    $response->assertRedirect(route('organizations.edit', $organization));
});

it('deletes the organization', function () {
    $organization = Organization::factory()->create();

    $response = $this->delete(
        route('organizations.destroy', $organization)
    );

    $response->assertRedirect(route('organizations.index'));

    $this->assertModelMissing($organization);
});
