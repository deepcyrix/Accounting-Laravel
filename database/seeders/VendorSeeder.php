<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Vendor::factory(5)->create();
        Vendor::factory()->create(['first_name' => 'Test', 'last_name' => 'Vendor']);
    }
}
