<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Verb;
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
        $verbs = Verb::select('id')->get();
        Module::create(['name' => 'Role'])->verbs()->attach($verbs);
        Module::create(['name' => 'Permission'])->verbs()->attach($verbs);
        Module::create(['name' => 'Timezone'])->verbs()->attach($verbs);
        Module::create(['name' => 'Currency'])->verbs()->attach($verbs);
        Module::create(['name' => 'Module'])->verbs()->attach($verbs);
        Module::create(['name' => 'Verb'])->verbs()->attach($verbs);
        Module::create(['name' => 'Organization'])->verbs()->attach($verbs);
        Module::create(['name' => 'Platform'])->verbs()->attach($verbs);
        Module::create(['name' => 'User'])->verbs()->attach($verbs);
        Module::create(['name' => 'Perspective'])->verbs()->attach($verbs);
        Module::create(['name' => 'Default Signatory'])->verbs()->attach($verbs);
        Module::create(['name' => 'Approver'])->verbs()->attach($verbs);
    }
}
