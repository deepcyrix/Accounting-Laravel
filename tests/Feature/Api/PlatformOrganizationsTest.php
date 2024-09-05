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

it('gets platform organizations', function () {
    $platform = Platform::factory()->create();
    $organizations = Organization::factory()
        ->count(2)
        ->create([
            'platform_id' => $platform->id,
        ]);

    $response = $this->getJson(
        route('api.platforms.organizations.index', $platform)
    );

    $response->assertOk()->assertSee($organizations[0]->name);
});

it('stores the platform organizations', function () {
    $platform = Platform::factory()->create();
    $data = Organization::factory()
        ->make([
            'platform_id' => $platform->id,
        ])
        ->toArray();

    $response = $this->postJson(
        route('api.platforms.organizations.store', $platform),
        $data
    );

    $this->assertDatabaseHas('organizations', $data);

    $response->assertStatus(201)->assertJsonFragment($data);

    $organization = Organization::latest('id')->first();

    expect($organization->platform_id)->toEqual($platform->id);
});
