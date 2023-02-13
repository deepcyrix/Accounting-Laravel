<?php

namespace Database\Seeders;

use App\Models\Inflows\ServiceItem;
use Illuminate\Database\Seeder;

class ServiceItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ServiceItem::factory(10)->create();
    }
}
