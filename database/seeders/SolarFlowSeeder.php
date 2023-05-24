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
        $inflows = [
            'Sales Order', 'Invoice', 'Acknowledgment Receipt',
        ];

        $outflows = [
            'Payment Request', 'Cash Advance', 'Project Cash Advance', 'Cash Voucher', 'Check Voucher', 'Petty Cash Voucher', 'Budget Allocation',
        ];

        //refresh related entries on primecc
        $modules = array_merge($inflows, $outflows);
        Module::whereIn('name', $modules)->delete();
        foreach ($modules as $element) {
            Permission::where('name', 'like', '%' . pluralize($element))->delete();
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        setPermissionsTeamId(1);
        $mgr = Role::whereName('Manager')->whereActiveOrganizationId(1)->first();
        $user = Role::whereName('User')->whereActiveOrganizationId(1)->first();
        $verbs = Verb::select('id')->get();

        $permissions = [];
        foreach ($inflows as $inflow) {
            $mod = Module::whereName($inflow)->first();
            if (!$mod) {
                $mod = Module::create(['name' => $inflow, 'type' => 'inflows']);
            }
            $module = $mod->name;
            $mod->verbs()->attach($verbs);

            $vers = Verb::all();
            foreach ($vers as $vrb) {
                $pername = $vrb->name . ' ' . pluralize($module);
                $perm = Permission::whereName($pername)->first();
                if (!$perm) {
                    $perm = Permission::create(['name' => $pername]);
                }
                array_push($permissions, $perm);
            }
        }
        array_push($permissions, 'list users');
        $mgr->syncPermissions($permissions);

        // $permissions = [];
        foreach ($outflows as $outflow) {
            $mod = Module::whereName($outflow)->first();
            if (!$mod) {
                $mod = Module::create(['name' => $outflow, 'type' => 'outflows']);
            }
            $module = $mod->name;
            $mod->verbs()->attach($verbs);

            $vers = Verb::all();
            foreach ($vers as $vrb) {
                $pername = $vrb->name . ' ' . pluralize($module);
                $perm = Permission::whereName($pername)->first();
                if (!$perm) {
                    $perm = Permission::create(['name' => $pername]);
                }
                $perm = Permission::whereName($pername)->first();
                array_push($permissions, $perm);
            }
        }
        $mgr->syncPermissions($permissions);

        $org = Organization::find(1);
        $org->platforms()->attach(5);

        $user = User::find(2);
        $user->organizations()->attach(1);
    }
}
