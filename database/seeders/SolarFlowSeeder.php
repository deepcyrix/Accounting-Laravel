<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Organization;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\Verb;
use Illuminate\Database\Seeder;
use Str;

class SolarFlowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $inflows = ['Sales Order', 'Job Order', 'Sales Invoice', 'Service Invoice', 'Progress Billing Invoice', 'Acknowledgment Receipt', 'Other Inflow'];
        $outflows = ['Payment Request', 'Cash Advance', 'Project Cash Advance', 'Cash Voucher', 'Check Voucher', 'Petty Cash Voucher', 'Budget Allocation', 'Telex Voucher', 'Voucher'];

        $banking = ['Bank Account', 'Bank Transaction'];
        $funds = ['Custodian', 'Fund Account', 'Fund Transaction'];
        $reports = ['Cash Position', 'Rolling Cash Forecast', 'Aging Report', 'Arc Report', 'Overpayment'];
        $management = ['Masterlist', 'Organization', 'Project', 'Customer', 'Vendor', 'Service Item'];
        $others = ['User', 'Module', 'Role', 'Permission', 'Address', 'Product Item', 'Approver'];

        // Refresh related entries on primecc
        $modules = array_merge($inflows, $outflows, $banking, $funds, $reports, $management, $others);
        Module::whereIn('name', $modules)->delete();

        // Delete permissions based on module names
        Permission::where(function ($query) use ($modules) {
            foreach ($modules as $module) {
                $query->orWhere('name', 'like', '%'.strtolower(Str::slug(Str::plural($module), '-')));
            }
        })->delete();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        setPermissionsTeamId(1);
        $mgr = Role::create(['name' => 'Manager', 'active_organization_id' => 1]);
        $user = Role::create(['name' => 'User', 'active_organization_id' => 1]);
        $verbs = Verb::pluck('id');

        $admin = Role::create(['name' => 'Administrator', 'active_organization_id' => null]);
        $permissions = [];

        // Helper function to create modules, attach verbs, and create permissions
        $createModulePermissions = function ($modules, $type) use (&$permissions, $verbs) {
            foreach ($modules as $moduleName) {
                $mod = Module::firstOrCreate(['name' => $moduleName, 'type' => $type]);
                $mod->verbs()->sync($verbs);

                foreach ($verbs as $verbId) {
                    $pername = Verb::find($verbId)->name.' '.strtolower(Str::slug(Str::plural($moduleName), '-'));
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

        // $organization = Organization::find(1);
        // $organization->platforms()->attach(5);

        $adminacct = User::find(1);
        $adminacct->assignRole('Administrator');
        $user = User::find(2);
        $second_user = User::find(3);
        // Check if the user is not already attached to the organization
        if (! $user->organizations->contains($user->active_organization_id)) {
            $user->organizations()->attach(1);
            $user->assignRole('Manager');
        }

        // Check if the user is not already attached to the organization
        if (! $second_user->organizations->contains($second_user->active_organization_id)) {
            $second_user->organizations()->attach(1);
            $second_user->assignRole('Manager');
        }

    }
}
