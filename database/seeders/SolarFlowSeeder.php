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
        $reports = ['Cash Position', 'Rolling Cash Forecast'];

        // Refresh related entries on primecc
        $modules = array_merge($inflows, $outflows, $banking, $funds, $reports);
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
        $mgr = Role::whereName('Manager')->whereActiveOrganizationId(1)->first();
        $userRole = Role::whereName('User')->whereActiveOrganizationId(1)->first();
        $verbs = Verb::pluck('id');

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

        $permissions[] = 'list users';
        $mgr->syncPermissions($permissions);

        $organization = Organization::find(1);
        $organization->platforms()->attach(5);

        $user = User::find(2);
        // Check if the user is not already attached to the organization
        if (!$user->organizations->contains($user->active_organization_id)) {
            $user->organizations()->attach(1);
        }
    }
}
