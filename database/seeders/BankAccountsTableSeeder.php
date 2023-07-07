<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BankAccountsTableSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create();

        for ($i = 1; $i <= 10; $i++) {
            DB::table('bank_accounts')->insert([
                'organization_id' => 1,
                'bank_id' => $faker->numberBetween(1, 47),
                'account_number' => vaultin($faker->bankAccountNumber),
                'routing_number' => $faker->optional()->bankRoutingNumber,
                'account_type_id' => $faker->numberBetween(1, 5),
                'currency_id' => 111,
                'label' => $faker->optional()->word,
                'created_at' => now(),
                'updated_at' => now(),
                'creator_id' => 2,
            ]);
        }
    }
}
