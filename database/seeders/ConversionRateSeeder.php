<?php

namespace Database\Seeders;

use App\Models\ConversionRate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConversionRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rates = [
            ['date' => '2023-12-01', 'amount' => 55.451],
            ['date' => '2023-12-04', 'amount' => 55.480],
            ['date' => '2023-12-05', 'amount' => 55.320],
            ['date' => '2023-12-06', 'amount' => 55.376],
        ];
        foreach ($rates as $rate) {
            ConversionRate::create($rate);
        }
    }
}
