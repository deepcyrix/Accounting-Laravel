<?php

namespace Database\Seeders;

use App\Models\Funds\Custodian;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustodiansSeeder extends Seeder
{
    public function run()
    {
        // Custodian::withoutEvents(function(){
        //     Custodian::factory(10)->create();
        // });
        $faker = Factory::create();

        $user = Auth::loginUsingId(1);
        
        for ($i = 1; $i <= 10; $i++) {
            $data = [
                'organization_id' => 1,
                'name' => $faker->name(),
                'position' => $faker->word,
                'email' => $faker->email(),
                'contact_num' => $faker->phoneNumber(),
            ];

            Auth::guard()->setUser($user);
            $custodian = new Custodian($data);
            $custodian->save();
        }
    }
}
