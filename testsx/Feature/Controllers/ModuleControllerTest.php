<?php

use App\Models\Module;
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

it('displays index view with modules', function () {
    $modules = Module::factory()
        ->count(5)
        ->create();

    $response = $this->get(route('modules.index'));

    $response
        ->assertOk()
        ->assertViewIs('app.modules.index')
        ->assertViewHas('modules');
});

it('displays create view for module', function () {
    $response = $this->get(route('modules.create'));

    $response->assertOk()->assertViewIs('app.modules.create');
});

it('stores the module', function () {
    $data = Module::factory()
        ->make()
        ->toArray();

    $response = $this->post(route('modules.store'), $data);

    $this->assertDatabaseHas('modules', $data);

    $module = Module::latest('id')->first();

    $response->assertRedirect(route('modules.edit', $module));
});

it('displays show view for module', function () {
    $module = Module::factory()->create();

    $response = $this->get(route('modules.show', $module));

    $response
        ->assertOk()
        ->assertViewIs('app.modules.show')
        ->assertViewHas('module');
});

it('displays edit view for module', function () {
    $module = Module::factory()->create();

    $response = $this->get(route('modules.edit', $module));

    $response
        ->assertOk()
        ->assertViewIs('app.modules.edit')
        ->assertViewHas('module');
});

it('updates the module', function () {
    $module = Module::factory()->create();

    $data = [
        'name' => $this->faker->name,
    ];

    $response = $this->put(route('modules.update', $module), $data);

    $data['id'] = $module->id;

    $this->assertDatabaseHas('modules', $data);

    $response->assertRedirect(route('modules.edit', $module));
});

it('deletes the module', function () {
    $module = Module::factory()->create();

    $response = $this->delete(route('modules.destroy', $module));

    $response->assertRedirect(route('modules.index'));

    $this->assertModelMissing($module);
});
