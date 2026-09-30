<?php

namespace Database\Seeders;

use Database\Seeders\SampleData\SampleDataSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(VerbSeeder::class);
        $this->call(ModuleSeeder::class);
        $this->call(RolesAndPermissionsSeeder::class);

        if (filter_var(env('SAMPLE_DATA', false), FILTER_VALIDATE_BOOLEAN) || env('APP_ENV') === 'local') {
            $this->call(SampleDataSeeder::class);
        }
    }
}
