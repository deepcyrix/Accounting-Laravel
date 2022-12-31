<?php

namespace Database\Seeders;

use App\Models\Perspective;
use Illuminate\Database\Seeder;

class PerspectiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Perspective::factory()
            ->count(5)
            ->create();
    }
}
