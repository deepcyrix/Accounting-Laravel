<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Platform;
use Illuminate\Database\Seeder;
use Str;

class NewOrganizationFlowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Fetch Organization or Create One
        $name = 'SolarNRG Philippines Inc';
        $organization = Organization->whereName($name)->first();
        if (! $organization) {
            $uuid = Str::uuid();
            $organization = Organization::create([
                'name' => $name,
                'type' => 'local',
                'status' => 'active',
            ]);
        }

        //Fetch if linked with platform
        $platform = Platform::whereAlias('solarflow')->first();
        if ($organization->platforms()->where('alias', 'solarflow')->exists()) {
            // The organization has a platform with the alias 'solarflow'
        } else {
            // The organization does not have a platform with the alias 'solarflow'
        }
    }
}
