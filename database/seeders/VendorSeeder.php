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
        Vendor::factory(5)->create(['organization_id' => 1]);
        Vendor::factory()->create(['first_name' => 'Test', 'last_name' => 'Vendor', 'organization_id' => 1]);

        Vendor::factory(5)->create(['organization_id' => 2]);
        Vendor::factory()->create(['first_name' => 'Test', 'last_name' => 'Vendor', 'organization_id' => 2]);
        
        Vendor::factory(5)->create(['organization_id' => 3]);
        Vendor::factory()->create(['first_name' => 'Test', 'last_name' => 'Vendor', 'organization_id' => 3]);

        Vendor::factory(5)->create(['organization_id' => 7]);
        Vendor::factory()->create(['first_name' => 'Test', 'last_name' => 'Vendor', 'organization_id' => 7]);
    }
}
