<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Verb;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    use WithoutModelEvents;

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
                Permission::create(['name' => $verb . ' ' . pluralize($entity)]);
            }
        }

        Permission::create(['name' => 'view dashboard area']);
        Permission::create(['name' => 'view account area']);
        Permission::create(['name' => 'view system area']);
        Permission::create(['name' => 'view company']);
        Permission::create(['name' => 'update company']);

        // create roles and assign created permissions
        $admin = Role::create(['name' => 'Administrator', 'active_organization_id' => null]);
        setPermissionsTeamId(1);
        $admin->givePermissionTo(Permission::all());

        // $user = User::find(1);
        // $user->assignRole('Administrator');

        $mgr = Role::create(['name' => 'Manager', 'active_organization_id' => 1]);
        $user = Role::create(['name' => 'User', 'active_organization_id' => 1]);
    }
}
