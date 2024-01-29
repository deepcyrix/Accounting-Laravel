<?php

namespace Database\Seeders;

use App\Models\Module;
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
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $entities = Module::pluck('name');
        $verbs = Verb::pluck('name');

        foreach ($entities as $entity) {
            foreach ($verbs as $verb) {
                Permission::create(['name' => $verb . ' ' . strtolower(Str::studly($entity))]);
            }
        }

        Permission::create(['name' => 'view dashboard area']);
        Permission::create(['name' => 'view account area']);
        Permission::create(['name' => 'view system area']);
        Permission::create(['name' => 'view company']);
        Permission::create(['name' => 'update company']);

        //Reports
        Permission::create(['name' => 'view cash position']);
        Permission::create(['name' => 'view rolling cash']);
        Permission::create(['name' => 'view aging report']);
        Permission::create(['name' => 'export aging report']);
        Permission::create(['name' => 'view arc report']);
        Permission::create(['name' => 'view overpayments']);

        // create roles and assign created permissions
        $admin = Role::create(['name' => 'Administrator', 'active_organization_id' => null]);
        setPermissionsTeamId(1);
        $admin->givePermissionTo(Permission::all());

        $mgr = Role::create(['name' => 'Manager', 'active_organization_id' => 1]);
        Permission::create(['name' => 'list cashadvances']);
        $mgr->givePermissionTo(['list cashadvances']);
        $user = Role::create(['name' => 'User', 'active_organization_id' => 1]);
    }
}
