<?php

namespace Database\Seeders;

use App\Models\Timezone;
use Illuminate\Database\Seeder;

class TimezoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Timezone::create([
            'country' => 'United States',
            'city' => 'New York',
            'timezone' => 'Canada/Atlantic',
        ]);
        Timezone::create([
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'timezone' => 'Pacific/Auckland',
        ]);
        Timezone::create([
            'country' => 'United States',
            'city' => 'Texas',
            'timezone' => 'US/Central',
        ]);
        Timezone::create([
            'country' => 'United States',
            'city' => 'Wyoming',
            'timezone' => 'US/Mountain',
        ]);
        Timezone::create([
            'country' => 'United States',
            'city' => 'California',
            'timezone' => 'US/Mountain',
        ]);
    }
}
