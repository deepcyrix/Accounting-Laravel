<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Verb;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $verbs = Verb::select('id')->get();

        $inflows = [
            'Sales Order', 'Invoice', 'Acknowledgment Receipt'
        ];

        $outflows = [
            'Payment Request', 'Cash Advance', 'Project Cash Advance', 'Cash Voucher', 'Check Voucher', 'Petty Cash Voucher', 'Budget Allocation'
        ];

        setPermissionsTeamId(1);
        $mgr = Role::whereName('Manager')->whereActiveOrganizationId(1)->first();
        $user = Role::whereName('User')->whereActiveOrganizationId(1)->first();

        $permissions = [];
        foreach($inflows as $inflow){
            $mod = Module::whereName($inflow)->first();
            if(!$mod){
                $mod = Module::create(['name' => $inflow, 'type' => 'inflows']);
            }
            $module = $mod->name;
            $mod->verbs()->attach($verbs);

            $vers = Verb::all();
            foreach($vers as $vrb) {
                $pername = $vrb->name . ' ' . pluralize($module);
                $perm = Permission::whereName($pername)->first();
                if(!$perm){
                    $perm = Permission::create(['name' => $pername]);
                }
                array_push($permissions, $perm);
            }
        }
        $mgr->syncPermissions($permissions);

        $permissions = [];
        foreach($outflows as $outflow){
            $mod = Module::whereName($outflow)->first();
            if(!$mod){
                $mod = Module::create(['name' => $outflow, 'type' => 'outflows']);
            }
            $module = $mod->name;
            $mod->verbs()->attach($verbs);

            $vers = Verb::all();
            foreach($vers as $vrb) {
                $pername = $vrb->name . ' ' . pluralize($module);
                $perm = Permission::whereName($pername)->first();
                if(!$perm){
                    $perm = Permission::create(['name' => $pername]);
                }
                Permission::insertOrIgnore(['guard_name' => 'web', 'name' => $pername]);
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
