<?php

namespace Database\Seeders;

use App\Models\Inflows\InflowStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InflowStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        InflowStatus::create([
            'type' => 'so',
            'name' => 'drafting'
        ]);

        InflowStatus::create([
            'type' => 'so',
            'name' => 'done'
        ]);

        InflowStatus::create([
            'type' => 'so',
            'name' => 'sent'
        ]);

        InflowStatus::create([
            'type' => 'so',
            'name' => 'cancelled'
        ]);

        InflowStatus::create([
            'type' => 'inv',
            'name' => 'drafting'
        ]);

        InflowStatus::create([
            'type' => 'inv',
            'name' => 'done'
        ]);

        InflowStatus::create([
            'type' => 'inv',
            'name' => 'sent'
        ]);
    }
}
