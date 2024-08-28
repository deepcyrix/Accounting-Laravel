<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Customer::factory(5)->create(['organization_id' => 1]);
        Customer::factory()->create(['first_name' => 'Test', 'last_name' => 'Customer', 'organization_id' => 1]);

        Customer::factory(5)->create(['organization_id' => 2]);
        Customer::factory()->create(['first_name' => 'Test', 'last_name' => 'Customer', 'organization_id' => 2]);

        Customer::factory(5)->create(['organization_id' => 3]);
        Customer::factory()->create(['first_name' => 'Test', 'last_name' => 'Customer', 'organization_id' => 3]);

        Customer::factory(5)->create(['organization_id' => 7]);
        Customer::factory()->create(['first_name' => 'Test', 'last_name' => 'Customer', 'organization_id' => 7]);
    }
}
