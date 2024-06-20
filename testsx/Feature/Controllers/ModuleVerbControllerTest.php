<?php

use App\Models\Module;
use App\Models\User;
use App\Models\Verb;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);
uses(\Illuminate\Foundation\Testing\WithFaker::class);

beforeEach(function () {
    $this->actingAs(
        User::factory()->create(['email' => 'admin@admin.com'])
    );

    $this->seed(\Database\Seeders\PermissionsSeeder::class);

    $this->withoutExceptionHandling();
});

it('displays index view with module verbs', function () {
    $moduleVerbs = Verb::factory()
        ->count(5)
        ->create();

    $response = $this->get(route('module-verbs.index'));

    $response
        ->assertOk()
        ->assertViewIs('app.module_verbs.index')
        ->assertViewHas('moduleVerbs');
});

it('displays create view for module verb', function () {
    $response = $this->get(route('module-verbs.create'));

    $response->assertOk()->assertViewIs('app.module_verbs.create');
});

it('stores the module verb', function () {
    $data = Verb::factory()
        ->make()
        ->toArray();

    $response = $this->post(route('module-verbs.store'), $data);

    $this->assertDatabaseHas('module_verbs', $data);

    $moduleVerb = Verb::latest('id')->first();

    $response->assertRedirect(route('module-verbs.edit', $moduleVerb));
});

it('displays show view for module verb', function () {
    $moduleVerb = Verb::factory()->create();

    $response = $this->get(route('module-verbs.show', $moduleVerb));

    $response
        ->assertOk()
        ->assertViewIs('app.module_verbs.show')
        ->assertViewHas('moduleVerb');
});

it('displays edit view for module verb', function () {
    $moduleVerb = Verb::factory()->create();

    $response = $this->get(route('module-verbs.edit', $moduleVerb));

    $response
        ->assertOk()
        ->assertViewIs('app.module_verbs.edit')
        ->assertViewHas('moduleVerb');
});

it('updates the module verb', function () {
    $moduleVerb = Verb::factory()->create();

    $module = Module::factory()->create();

    $data = [
        'name' => $this->faker->name,
        'module_id' => $module->id,
    ];

    $response = $this->put(
        route('module-verbs.update', $moduleVerb),
        $data
    );

    $data['id'] = $moduleVerb->id;

    $this->assertDatabaseHas('module_verbs', $data);

    $response->assertRedirect(route('module-verbs.edit', $moduleVerb));
});

it('deletes the module verb', function () {
    $moduleVerb = Verb::factory()->create();

    $response = $this->delete(route('module-verbs.destroy', $moduleVerb));

    $response->assertRedirect(route('module-verbs.index'));

    $this->assertModelMissing($moduleVerb);
});
