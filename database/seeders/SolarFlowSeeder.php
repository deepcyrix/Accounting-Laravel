<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Verb;
use App\Models\Role;
use App\Models\Permission;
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
            'Payment Request', 'Cash Advance', 'Project Cash Advance', 'Cash Voucher', 'Check Voucher', 'Petty Cash Voucher'
        ];

        setPermissionsTeamId(1);
        $mgr = Role::whereName('Manager')->whereActiveOrganizationId(1)->first();
        $user = Role::whereName('User')->whereActiveOrganizationId(1)->first();

        foreach($inflows as $inflow){
            Module::insertOrIgnore(['name' => $inflow,]);
            $mod = Module::whereName($inflow)->first();
            $module = $mod->name;
            $mod->verbs()->attach($verbs);

            $vers = Verb::all();
            // $permissions = [];
            foreach($vers as $vrb) {
                $pername = $vrb->name . ' ' . pluralize($module);
                Permission::insertOrIgnore(['guard_name' => 'web', 'name' => $pername]);
                $perm = Permission::whereName($pername)->first();
                // array_push($permissions, $perm);
            }
            // $mgr->syncPermissions($permissions);
        }

        foreach($outflows as $outflow){
            Module::insertOrIgnore(['name' => $outflow,]);
            $mod = Module::whereName($outflow)->first();
            $module = $mod->name;
            $mod->verbs()->attach($verbs);

            $vers = Verb::all();
            // $permissions = [];
            foreach($vers as $vrb) {
                $pername = $vrb->name . ' ' . pluralize($module);
                Permission::insertOrIgnore(['guard_name' => 'web', 'name' => $pername]);
                $perm = Permission::whereName($pername)->first();
                // array_push($permissions, $perm);
            }
            // $mgr->syncPermissions($permissions);
        }
    }
}
