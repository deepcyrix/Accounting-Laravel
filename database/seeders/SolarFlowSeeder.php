<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Organization;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\Verb;
use Illuminate\Database\Seeder;

class SolarFlowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $inflows = ['Sales Order', 'Invoice', 'Acknowledgment Receipt', 'Other Inflow'];
        $outflows = ['Payment Request', 'Cash Advance', 'Project Cash Advance', 'Cash Voucher', 'Check Voucher', 'Petty Cash Voucher', 'Budget Allocation', 'Telex Voucher'];

        $banking = ['Bank Account', 'Bank Transaction'];
        $funds = ['Custodian', 'Fund Account', 'Fund Transaction'];
        $reports = ['Cash Position', 'Rolling Cash Forecast', 'Aging Report', 'Arc Report', 'Overpayment'];
        $management = ['Masterlist', 'Organization', 'Project', 'Customer', 'Vendor', 'Service Item'];
        $others = ['User', 'Module', 'Role', 'Permission', 'Address'];

        // Refresh related entries on primecc
        $modules = array_merge($inflows, $outflows, $banking, $funds, $reports, $management, $others);
        // Delete modules
        Module::whereIn('name', $modules)->delete();

        // Delete permissions based on module names
        Permission::where(function ($query) use ($modules) {
            foreach ($modules as $module) {
                $query->orWhere('name', 'like', '%' . pluralize($module));
            }
        })->delete();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        setPermissionsTeamId(1);
        // $mgr = Role::whereName('Manager')->whereActiveOrganizationId(1)->first();
        // $userRole = Role::whereName('User')->whereActiveOrganizationId(1)->first();
        $mgr = Role::create(['name' => 'Manager', 'active_organization_id' => 1]);
        $user = Role::create(['name' => 'User', 'active_organization_id' => 1]);
        $verbs = Verb::pluck('id');

        $admin = Role::create(['name' => 'Administrator', 'active_organization_id' => null]);
        // $admin->givePermissionTo(Permission::all());

        $permissions = [];

        // Helper function to create modules, attach verbs, and create permissions
        $createModulePermissions = function ($modules, $type) use (&$permissions, $verbs) {
            foreach ($modules as $moduleName) {
                $mod = Module::firstOrCreate(['name' => $moduleName, 'type' => $type]);
                $mod->verbs()->sync($verbs);

                foreach ($verbs as $verbId) {
                    $pername = Verb::find($verbId)->name . ' ' . pluralize($moduleName);
                    $perm = Permission::firstOrCreate(['name' => $pername]);
                    $permissions[] = $perm;
                }
            }
        };

        $createModulePermissions($inflows, 'inflows');
        $createModulePermissions($outflows, 'outflows');
        $createModulePermissions($banking, 'banking');
        $createModulePermissions($funds, 'funds');
        $createModulePermissions($reports, 'reports');
        $createModulePermissions($management, 'management');
        $mgr->syncPermissions($permissions);
        $createModulePermissions($others, 'others');

        // $permissions[] = 'list users';

        $organization = Organization::find(1);
        $organization->platforms()->attach(5);

        $adminacct = User::find(1);
        $adminacct->assignRole('Administrator');
        $user = User::find(2);
        // Check if the user is not already attached to the organization
        if (!$user->organizations->contains($user->active_organization_id)) {
            $user->organizations()->attach(1);
            $user->assignRole('Manager');
        }
    }
}
