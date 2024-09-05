<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);
uses(\Illuminate\Foundation\Testing\WithFaker::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create(['email' => 'admin@admin.com']));

    $this->seed(\Database\Seeders\PermissionsSeeder::class);

    $this->withoutExceptionHandling();
});

it('displays index view with permissions', function () {
    $response = $this->get(route('permissions.index'));

    $response
        ->assertOk()
        ->assertViewIs('app.permissions.index')
        ->assertViewHas('permissions');
});

it('displays create view for permission', function () {
    $response = $this->get(route('permissions.create'));

    $response->assertOk()->assertViewIs('app.permissions.create');
});

it('stores the permission', function () {
    $response = $this->post(route('permissions.store'), [
        'name' => 'list secretaries',
        'roles' => [],
    ]);

    $this->assertDatabaseHas('permissions', ['name' => 'list secretaries']);

    $permission = Permission::latest('id')->first();

    $response->assertRedirect(route('permissions.edit', $permission));
});

it('displays show view for permission', function () {
    $permission = Permission::first();

    $response = $this->get(route('permissions.show', $permission));

    $response
        ->assertOk()
        ->assertViewIs('app.permissions.show')
        ->assertViewHas('permission');
});

it('displays edit view for permission', function () {
    $permission = Permission::first();

    $response = $this->get(route('permissions.edit', $permission));

    $response
        ->assertOk()
        ->assertViewIs('app.permissions.edit')
        ->assertViewHas('permission');
});

it('updates the permission', function () {
    $permission = Permission::first();

    $data = [
        'name' => 'list managers',
        'roles' => [],
    ];

    $response = $this->put(route('permissions.update', $permission), $data);

    $this->assertDatabaseHas('permissions', [
        'id' => $permission->id,
        'name' => 'list managers',
    ]);

    $response->assertRedirect(route('permissions.edit', $permission));
});

it('deletes the permission', function () {
    $permission = Permission::first();

    $response = $this->delete(route('permissions.destroy', $permission));

    $response->assertRedirect(route('permissions.index'));

    $this->assertModelMissing($permission);
});
