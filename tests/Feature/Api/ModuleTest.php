<?php

use App\Models\Module;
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

it('gets modules list', function () {
    $modules = Module::factory()
        ->count(5)
        ->create();

    $response = $this->getJson(route('api.modules.index'));

    $response->assertOk()->assertSee($modules[0]->name);
});

it('stores the module', function () {
    $data = Module::factory()
        ->make()
        ->toArray();

    $response = $this->postJson(route('api.modules.store'), $data);

    $this->assertDatabaseHas('modules', $data);

    $response->assertStatus(201)->assertJsonFragment($data);
});

it('updates the module', function () {
    $module = Module::factory()->create();

    $data = [
        'name' => $this->faker->name,
    ];

    $response = $this->putJson(route('api.modules.update', $module), $data);

    $data['id'] = $module->id;

    $this->assertDatabaseHas('modules', $data);

    $response->assertOk()->assertJsonFragment($data);
});

it('deletes the module', function () {
    $module = Module::factory()->create();

    $response = $this->deleteJson(route('api.modules.destroy', $module));

    $this->assertModelMissing($module);

    $response->assertNoContent();
});
