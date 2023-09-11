<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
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
        $this->call(VerbSeeder::class);
        $this->call(ModuleSeeder::class);
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call(UsersTableSeeder::class);

        setPermissionsTeamId(1);
        $mgr = Role::whereName('Manager')->whereActiveOrganizationId(1)->first();
        $user = Role::whereName('User')->whereActiveOrganizationId(1)->first();

        $this->call(CustomerSeeder::class);
        $this->call(VendorSeeder::class);
        $this->call(ProjectSeeder::class);
        $this->call(InvoicePeriodsTableSeeder::class);
        $this->call(AccountTypeSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(SolarFlowSeeder::class);
        $this->call(BankAccountsTableSeeder::class);
        // $this->call(BankTransactionsSeeder::class);
        $this->call(DefaultSignatoriesSeeder::class);
        // $this->call(BankFlowSeeder::class);

        $file = new Filesystem;
        $file->cleanDirectory('storage/app/attachments');
        $file->cleanDirectory('storage/app/avatars');
        $file->cleanDirectory('storage/app/logos');

        // $this->call(TestAccountsSeeder::class);

        $this->command->info('done seeding..');
    }
}
