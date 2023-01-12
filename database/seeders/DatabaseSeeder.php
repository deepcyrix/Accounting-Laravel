<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Asseco\CustomFields\Database\Seeders\CustomFieldPackageSeeder;
use Asseco\CustomFields\Database\Seeders\PlainTypeSeeder;
use Illuminate\Database\Seeder;
use Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        setPermissionsTeamId(1);
        $mgr = Role::whereName('Manager')->whereActiveOrganizationId(1)->first();
        $user = Role::whereName('User')->whereActiveOrganizationId(1)->first();
        $perm = Permission::whereName('list paymentrequests')->first();
        if(!$perm){
            Permission::create(['name' => 'list paymentrequests']);
        }
        $mgr->givePermissionTo(['list paymentrequests']);
        // $mgr->givePermissionTo(['list salesorder']);
        //$user->givePermissionTo(['list cashadvances']);
        $user->givePermissionTo(['list paymentrequests']);

        $this->call(InflowStatusSeeder::class);
        $this->call(CustomerSeeder::class);
        $this->call(ProjectSeeder::class);
        $this->call(InvoicePeriodsTableSeeder::class);
        $this->call(ServiceItemsTableSeeder::class);
        $this->call(AccountTypeSeeder::class);
        $this->command->info('done seeding..');

        // Add the master administrator, user id of 1
        // User::create([
        //     'active_organization_id' => 1,
        //     'first_name' => 'Cyrus',
        //     'last_name' => 'Dela Cruz',
        //     'email' => 'cyrus@shepherdscribe.com',
        //     'avatar' => null,
        //     'uuid' => Str::uuid(),
        //     'bio' => 'Test Admin',
        //     'phone' => '0916 265 9352',
        //     'password' => bcrypt('2023AdminYarn?#$'),
        // ])->markEmailAsVerified();

        // $this->call(ModuleSeeder::class);
        // $this->call(VerbSeeder::class);
        // $this->call(TimezoneSeeder::class);
        // $this->call(RolesAndPermissionsSeeder::class);
        // $this->call(OrganizationSeeder::class);
        // $this->call(PerspectiveSeeder::class);
        // $this->call(PlainTypeSeeder::class);
        // $this->call(UsersTableSeeder::class);
        // $this->call(PlatformSeeder::class);
        
        // $this->call(CustomFieldPackageSeeder::class);
    }
}
