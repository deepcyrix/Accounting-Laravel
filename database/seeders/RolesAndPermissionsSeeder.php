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

        $testTechStaff = Role::create(['name' => 'Staff', 'active_organization_id' => 6]);
        $testTechStaff->syncPermissions($inflowPermissions);

        $testTechSupervisor = Role::create(['name' => 'Supervisor', 'active_organization_id' => 6]);
        $testTechSupervisor->syncPermissions($allPermissions);

        // Assign Administrator to user 1 (global role)
        setPermissionsTeamId(1);
        $adminUser = User::find(1);
        if ($adminUser) {
            $adminUser->assignRole('Administrator');
        }

        // START Assign Supervisor to users (TestTech Innovation)
        setPermissionsTeamId(6);
        $testTechSupervisorUsers = User::whereIn('id', [3, 9, 11, 12, 14,])->get();
        foreach ($testTechSupervisorUsers as $supervisorUser) {
            $supervisorUser->assignRole('Supervisor');
        }
        $testTechStaffUsers = User::whereIn('id', [13, 16, 17, 18, 19])->get();
        foreach ($testTechStaffUsers as $staffUser) {
            $staffUser->assignRole('Staff');
        }
        // End Assign Supervisor and Staff to TestTech Innovation users

        // Assign Supervisor to user 11 (Zion Corp)
        setPermissionsTeamId(9);
        $superVisorUsers = User::whereIn('id', [2, 3, 10])->get();
        foreach ($superVisorUsers as $supervisorUser) {
            $supervisorUser->assignRole('Supervisor');
        }

        // Assign Staff to users 10, 12-19 (Zion Corp)
        $staffUsers = User::whereIn('id', [11, 12, 13, 14, 15, 16, 17, 18, 19])->get();
        foreach ($staffUsers as $user) {
            $user->assignRole('Staff');
        }
    }
}
