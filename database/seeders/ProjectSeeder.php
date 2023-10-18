<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Project::create([
            'name' => 'New Era University',
            'organization_id' => 1,
            'customer_id' => 1,
        ]);

        Project::create([
            'name' => 'New Era Company',
            'organization_id' => 1,
            'customer_id' => 1,
        ]);
    }
}
