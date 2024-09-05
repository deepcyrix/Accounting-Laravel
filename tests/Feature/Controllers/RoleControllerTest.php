<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);
uses(\Illuminate\Foundation\Testing\WithFaker::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create(['email' => 'admin@admin.com']));

    $this->seed(\Database\Seeders\PermissionsSeeder::class);

    $this->withoutExceptionHandling();
});

it('displays index view with roles', function () {
    $response = $this->get(route('roles.index'));

    $response
        ->assertOk()
        ->assertViewIs('app.roles.index')
        ->assertViewHas('roles');
});

it('displays create view for role', function () {
    $response = $this->get(route('roles.create'));

    $response->assertOk()->assertViewIs('app.roles.create');
});

it('stores the role', function () {
    $response = $this->post(route('roles.store'), [
        'name' => 'secretary',
        'permissions' => [],
    ]);

    $this->assertDatabaseHas('roles', ['name' => 'secretary']);

    $role = Role::latest('id')->first();

    $response->assertRedirect(route('roles.edit', $role));
});

it('displays show view for role', function () {
    $role = Role::first();

    $response = $this->get(route('roles.show', $role));

    $response
        ->assertOk()
        ->assertViewIs('app.roles.show')
        ->assertViewHas('role');
});

it('displays edit view for role', function () {
    $role = Role::first();

    $response = $this->get(route('roles.edit', $role));

    $response
        ->assertOk()
        ->assertViewIs('app.roles.edit')
        ->assertViewHas('role');
});

it('updates the role', function () {
    $role = Role::first();

    $data = [
        'name' => 'manager',
        'permissions' => [],
    ];

    $response = $this->put(route('roles.update', $role), $data);

    $this->assertDatabaseHas('roles', [
        'id' => $role->id,
        'name' => 'manager',
    ]);

    $response->assertRedirect(route('roles.edit', $role));
});

it('deletes the role', function () {
    $role = Role::first();

    $response = $this->delete(route('roles.destroy', $role));

    $response->assertRedirect(route('roles.index'));

    $this->assertModelMissing($role);
});
