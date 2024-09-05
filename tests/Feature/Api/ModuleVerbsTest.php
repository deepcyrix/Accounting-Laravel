<?php

use App\Models\Module;
use App\Models\User;
use App\Models\Verb;
use Laravel\Sanctum\Sanctum;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);
uses(\Illuminate\Foundation\Testing\WithFaker::class);

beforeEach(function () {
    $user = User::factory()->create(['email' => 'admin@admin.com']);

    Sanctum::actingAs($user, [], 'web');

    $this->seed(\Database\Seeders\PermissionsSeeder::class);

    $this->withoutExceptionHandling();
});

it('gets module module verbs', function () {
    $module = Module::factory()->create();
    $moduleVerbs = Verb::factory()
        ->count(2)
        ->create([
            'module_id' => $module->id,
        ]);

    $response = $this->getJson(
        route('api.modules.module-verbs.index', $module)
    );

    $response->assertOk()->assertSee($moduleVerbs[0]->name);
});

it('stores the module module verbs', function () {
    $module = Module::factory()->create();
    $data = Verb::factory()
        ->make([
            'module_id' => $module->id,
        ])
        ->toArray();

    $response = $this->postJson(
        route('api.modules.module-verbs.store', $module),
        $data
    );

    $this->assertDatabaseHas('module_verbs', $data);

    $response->assertStatus(201)->assertJsonFragment($data);

    $moduleVerb = Verb::latest('id')->first();

    expect($moduleVerb->module_id)->toEqual($module->id);
});
