<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Asseco\CustomFields\Database\Seeders\CustomFieldPackageSeeder;
use Asseco\CustomFields\Database\Seeders\PlainTypeSeeder;
use Illuminate\Database\Seeder;
use Str;
use Illuminate\Filesystem\Filesystem;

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
        // $mgr->givePermissionTo(['list paymentrequests']);
        // $mgr->givePermissionTo(['list salesorder']);
        // $user->givePermissionTo(['list cashadvances']);
        // $user->givePermissionTo(['list paymentrequests']);

        $this->call(InflowStatusSeeder::class);
        $this->call(CustomerSeeder::class);
        $this->call(ProjectSeeder::class);
        $this->call(InvoicePeriodsTableSeeder::class);
        $this->call(ServiceItemsTableSeeder::class);
        $this->call(AccountTypeSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(SolarFlowSeeder::class);

        $file = new Filesystem;
        $file->cleanDirectory('storage/app/attachments');
        $file->cleanDirectory('storage/app/avatars');
        $file->cleanDirectory('storage/app/logos');

        $this->command->info('done seeding..');
    }
}
