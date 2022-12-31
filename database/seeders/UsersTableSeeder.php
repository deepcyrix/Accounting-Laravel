<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::find(1);
        $admin->assignRole('Administrator');

        $mgr = User::create([
            'active_organization_id' => 1,
            'first_name' => 'Elyon Cypher',
            'last_name' => 'Dela Cruz',
            'email' => 'elyon@shepherdscribe.com',
            'avatar' => null,
            'uuid' => Str::uuid(),
            'bio' => 'Test Client',
            'password' => bcrypt('2023ClientMgrYarn?#$'),
            'type' => 'clientend',
        ])->assignRole('Manager')->markEmailAsVerified();

        // $mgr->organization

        User::create([
            'active_organization_id' => 1,
            'first_name' => 'Arkiden',
            'last_name' => 'Cipher',
            'email' => 'arkiden@shepherdscribe.com',
            'avatar' => null,
            'uuid' => Str::uuid(),
            'bio' => 'Test Client',
            'password' => bcrypt('2023ClientUserYarn?#$'),
            'type' => 'clientend',
        ])->assignRole('User')->markEmailAsVerified();
    }
}
