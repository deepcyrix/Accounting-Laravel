<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Module::create(['name' => 'Role']);
        Module::create(['name' => 'Permission']);
        Module::create(['name' => 'Timezone']);
        Module::create(['name' => 'Currency']);
        Module::create(['name' => 'Module']);
        Module::create(['name' => 'Verb']);
        Module::create(['name' => 'Organization']);
        Module::create(['name' => 'Platform']);
        Module::create(['name' => 'User']);
        Module::create(['name' => 'Perspective']);
    }
}
