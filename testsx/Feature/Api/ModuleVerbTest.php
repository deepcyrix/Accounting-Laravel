<?php

use App\Models\Module;
use App\Models\ModuleVerb;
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

it('gets module verbs list', function () {
    $moduleVerbs = ModuleVerb::factory()
        ->count(5)
        ->create();

    $response = $this->getJson(route('api.module-verbs.index'));

    $response->assertOk()->assertSee($moduleVerbs[0]->name);
});

it('stores the module verb', function () {
    $data = ModuleVerb::factory()
        ->make()
        ->toArray();

    $response = $this->postJson(route('api.module-verbs.store'), $data);

    $this->assertDatabaseHas('module_verbs', $data);

    $response->assertStatus(201)->assertJsonFragment($data);
});

it('updates the module verb', function () {
    $moduleVerb = ModuleVerb::factory()->create();

    $module = Module::factory()->create();

    $data = [
        'name' => $this->faker->name,
        'module_id' => $module->id,
    ];

    $response = $this->putJson(
        route('api.module-verbs.update', $moduleVerb),
        $data
    );

    $data['id'] = $moduleVerb->id;

    $this->assertDatabaseHas('module_verbs', $data);

    $response->assertOk()->assertJsonFragment($data);
});

it('deletes the module verb', function () {
    $moduleVerb = ModuleVerb::factory()->create();

    $response = $this->deleteJson(
        route('api.module-verbs.destroy', $moduleVerb)
    );

    $this->assertModelMissing($moduleVerb);

    $response->assertNoContent();
});
