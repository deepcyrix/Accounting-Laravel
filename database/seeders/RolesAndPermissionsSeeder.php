<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Organization;
use App\Models\User;
use App\Models\Verb;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        $targetOrganizationIds = [2, 3, 7];
        setPermissionsTeamId(1);
        $user = User::find(2);
        $second_user = User::find(3);
        $user->organizations()->detach();
        $second_user->organizations()->detach();
        $user->organizations()->attach(1); // DeepOffice Test
        $second_user->organizations()->attach(1); // DeepOffice Test
        foreach ($targetOrganizationIds as $id) {
            $organization = Organization::find($id);
            if ($organization) {
                app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
                setPermissionsTeamId($organization->id);
                // Create two roles for each organization
                $mgr = Role::create(['name' => 'Manager', 'active_organization_id' => $organization->id]);
                $user_role = Role::create(['name' => 'User', 'active_organization_id' => $organization->id]);


                $inflows = ['Sales Order', 'Job Order', 'Sales Invoice', 'Service Invoice', 'Progress Billing Invoice', 'Acknowledgment Receipt', 'Other Inflow'];
                $outflows = ['Payment Request', 'Cash Advance', 'Project Cash Advance', 'Cash Voucher', 'Check Voucher', 'Petty Cash Voucher', 'Budget Allocation', 'Telex Voucher', 'Voucher'];
        
                $banking = ['Bank Account', 'Bank Transaction'];
                $funds = ['Custodian', 'Fund Account', 'Fund Transaction'];
                $reports = ['Cash Position', 'Rolling Cash Forecast', 'Aging Report', 'Arc Report', 'Overpayment'];
                $management = ['Masterlist', 'Organization', 'Project', 'Customer', 'Vendor', 'Service Item'];
                $others = ['User', 'Address', 'Product Item', 'Approver'];
                $verbs = Verb::pluck('id');

                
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
                $createModulePermissions($others, 'others');
                $mgr->syncPermissions($permissions);

                
                // Check if the user is not already attached to the organization
                // if (! $user->organizations->contains($user->active_organization_id)) {
                
                $user->organizations()->attach($organization->id);
                $user->assignRole('Manager');
                // }

                // Check if the user is not already attached to the organization
                // if (! $second_user->organizations->contains($second_user->active_organization_id)) {
                    
                $second_user->organizations()->attach($organization->id);
                $second_user->assignRole('User');
                // }
            }
        }
    }
}
