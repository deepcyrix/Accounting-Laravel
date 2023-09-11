<?php

namespace Database\Seeders;

use App\Models\Verb;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VerbSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Verb::create(['name' => 'list']);
        Verb::create(['name' => 'view']);
        Verb::create(['name' => 'create']);
        Verb::create(['name' => 'update']);
        Verb::create(['name' => 'delete']);
        Verb::create(['name' => 'restore']);
        Verb::create(['name' => 'permanent-delete']);
        Verb::create(['name' => 'import']);
        Verb::create(['name' => 'export']);
        Verb::create(['name' => 'batch-delete']);
        Verb::create(['name' => 'batch-restore']);
        Verb::create(['name' => 'batch-permanent-delete']);
    }
}
