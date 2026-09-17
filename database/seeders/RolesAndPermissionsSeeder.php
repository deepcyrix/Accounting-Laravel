<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\User;
use App\Models\Verb;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        setPermissionsTeamId(9);

        $inflowModules = ['Sales Order', 'Job Order', 'Sales Invoice', 'Service Invoice', 'Progress Billing Invoice', 'Acknowledgment Receipt', 'Other Inflow'];
        $modules = Module::all()->pluck('name');
        $verbs = Verb::pluck('name');

        $inflowPermissions = [];
        foreach ($modules as $moduleName) {
            foreach ($verbs as $verb) {
                $name = $verb . ' ' . Str::plural(strtolower(Str::slug($moduleName, '-')));
                $perm = Permission::firstOrCreate(['name' => $name]);
            }
        }

        foreach ($inflowModules as $moduleName) {
            $name = $verb . ' ' . Str::plural(strtolower(Str::slug($moduleName, '-')));
            $permission = Permission::where('name', $name)->first();
            $inflowPermissions[] = $permission;
        }

        $allPermissions = Permission::all();

        $supervisor = Role::create(['name' => 'Supervisor', 'active_organization_id' => 9]);
        $supervisor->syncPermissions($allPermissions);

        $staff = Role::create(['name' => 'Staff', 'active_organization_id' => 9]);
        $staff->syncPermissions($inflowPermissions);

        $admin = Role::create(['name' => 'Administrator', 'active_organization_id' => null]);
        $admin->syncPermissions($allPermissions);

        // Assign Administrator to user 1 (global role)
        setPermissionsTeamId(1);
        $adminUser = User::find(1);
        if ($adminUser) {
            $adminUser->assignRole('Administrator');
        }

        // Assign Supervisor to user 11 (Zion Corp)
        setPermissionsTeamId(9);
        $superVisorUsers = User::whereIn('id', [2, 3, 11])->get();
        foreach ($superVisorUsers as $supervisorUser) {
            $supervisorUser->assignRole('Supervisor');
        }

        // Assign Staff to users 10, 12-19 (Zion Corp)
        $staffUsers = User::whereIn('id', [10, 12, 13, 14, 15, 16, 17, 18, 19])->get();
        foreach ($staffUsers as $user) {
            $user->assignRole('Staff');
        }
    }
}
