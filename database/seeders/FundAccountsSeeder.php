<?php

namespace Database\Seeders;

use App\Models\Funds\FundAccount;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FundAccountsSeeder extends Seeder
{
    public function run()
    {
        //FundAccount::withoutEvents(function(){
        $user = Auth::loginUsingId(1);
        Auth::guard()->setUser($user);
        FundAccount::factory(10)->create();
        // });
        // $faker = Factory::create();
        
        
        // for ($i = 1; $i <= 10; $i++) {
        //     $data = [
        //         'organization_id' => 1,
        //         'custodian_id' => $faker->numberBetween(1, 10),
        //         'currency_id' => $faker->numberBetween(1, 47),
        //         'category' => $faker->randomElement(['revolving','petty-cash']),
        //         'purpose' => 'purpose',
        //         'label' => $faker->word(),
        //     ];

        //     Auth::guard()->setUser($user);
        //     $model = new FundAccount($data);
        //     $model->save();
        // }
    }
}
