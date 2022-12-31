<?php

namespace Database\Seeders;

use App\Models\User;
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
