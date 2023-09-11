<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class TestAccountsSeeder extends Seeder
{
    public function run()
    {
        $organization = Organization::create([
            'name' => 'Test DeepOffice Inc.',
            'type' => 'deep',
            'status' => 'active',
            'uuid' => Str::uuid(),
            'logo' => 'logos/9a441423-6b9d-4e01-a09e-100c0f3925aa_330.png',
            'logo' => 'logos/9a441423-6b9d-4e01-a09e-100c0f3925aa_icon_650.png',
        ]);

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        setPermissionsTeamId($organization->id);

        // create roles and assign created permissions
        $admin = Role::create(['name' => 'Administrator', 'active_organization_id' => $organization->id]);
        $admin->givePermissionTo(Permission::all());

        $mgr = Role::create(['name' => 'Manager', 'active_organization_id' => $organization->id]);
        $user = Role::create(['name' => 'User', 'active_organization_id' => $organization->id]);

        $verifiedAdmin = User::create([
            'active_organization_id' => $organization->id,
            'first_name' => 'Tessia',
            'last_name' => 'Erilith',
            'email' => 't.erilith@deepofficegroup.com',
            'avatar' => null,
            'uuid' => Str::uuid(),
            'bio' => 'Test Verified Administrator',
            'password' => bcrypt('admin2023!'),
            'type' => 'deepend',
        ])->assignRole('Administrator')->markEmailAsVerified();

        $unverifiedAdministrator = User::create([
            'active_organization_id' => $organization->id,
            'first_name' => 'John Robert',
            'last_name' => 'Catalan',
            'email' => 'j.catalan@deepofficegroup.com',
            'avatar' => null,
            'uuid' => Str::uuid(),
            'bio' => 'Test Verified Administrator',
            'password' => bcrypt('admin2023!'),
            'type' => 'deepend',
        ])->assignRole('Administrator');

        $verifiedMgr = User::create([
            'active_organization_id' => $organization->id,
            'first_name' => 'Dan',
            'last_name' => 'Tuason',
            'email' => 'd.tuason@deepofficegroup.com',
            'avatar' => null,
            'uuid' => Str::uuid(),
            'bio' => 'Test Verified Administrator',
            'password' => bcrypt('admin2023!'),
            'type' => 'clientend',
        ])->assignRole('Manager')->markEmailAsVerified();

        $unverifiedMgr = User::create([
            'active_organization_id' => $organization->id,
            'first_name' => 'Harley',
            'last_name' => 'Tecson',
            'email' => 'h.tecson@deepofficegroup.com',
            'avatar' => null,
            'uuid' => Str::uuid(),
            'bio' => 'Test Verified Administrator',
            'password' => bcrypt('admin2023!'),
            'type' => 'clientend',
        ])->assignRole('Manager');

        $verifiedUser = User::create([
            'active_organization_id' => $organization->id,
            'first_name' => 'Rovelyn',
            'last_name' => 'Magsayo',
            'email' => 'r.magsayo@deepofficegroup.com',
            'avatar' => null,
            'uuid' => Str::uuid(),
            'bio' => 'Test Verified Administrator',
            'password' => bcrypt('admin2023!'),
            'type' => 'clientend',
        ])->assignRole('User')->markEmailAsVerified();

        $unverifiedUser = User::create([
            'active_organization_id' => $organization->id,
            'first_name' => 'Charity',
            'last_name' => 'Prudente',
            'email' => 'c.prudente@deepofficegroup.com',
            'avatar' => null,
            'uuid' => Str::uuid(),
            'bio' => 'Test Verified Administrator',
            'password' => bcrypt('admin2023!'),
            'type' => 'clientend',
        ])->assignRole('User');
    }
}
