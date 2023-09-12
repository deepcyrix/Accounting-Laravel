<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Platform::factory()->create(['name' => 'FileWell']);
        Platform::factory()->create(['name' => 'Prime91']);
        Platform::factory()->create(['name' => 'Velocity']);
        Platform::factory()->create(['name' => 'Pro']);
        Platform::create([
            'name' => 'Solar Overflow',
            'alias' => 'solarflow',
            'description' => 'Overflow exclusive for solarNRG',
            'url' => 'https://solarflow.test',
            'uuid' => Str::uuid(),
        ]);
    }
}
