<?php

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

it('gets platforms list', function () {
    $platforms = Platform::factory()
        ->count(5)
        ->create();

    $response = $this->getJson(route('api.platforms.index'));

    $response->assertOk()->assertSee($platforms[0]->name);
});

it('stores the platform', function () {
    $data = Platform::factory()
        ->make()
        ->toArray();

    $response = $this->postJson(route('api.platforms.store'), $data);

    unset($data['code']);

    $this->assertDatabaseHas('platforms', $data);

    $response->assertStatus(201)->assertJsonFragment($data);
});

it('updates the platform', function () {
    $platform = Platform::factory()->create();

    $data = [
        'code' => $this->faker->unique->text(255),
        'name' => $this->faker->name,
        'description' => $this->faker->sentence(15),
        'url' => $this->faker->url,
        'logo' => $this->faker->text(255),
    ];

    $response = $this->putJson(
        route('api.platforms.update', $platform),
        $data
    );

    unset($data['code']);

    $data['id'] = $platform->id;

    $this->assertDatabaseHas('platforms', $data);

    $response->assertOk()->assertJsonFragment($data);
});

it('deletes the platform', function () {
    $platform = Platform::factory()->create();

    $response = $this->deleteJson(
        route('api.platforms.destroy', $platform)
    );

    $this->assertSoftDeleted($platform);

    $response->assertNoContent();
});
