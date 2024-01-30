<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $icon = asset('doi/assets/branding/doi-icon.png');
        $logo = asset('doi/assets/branding/doi-logo.png');

        $uuid = Str::uuid();
        $organization = Organization::create([
            'name' => 'DeepOffice Inc.',
            'type' => 'deep',
            'status' => 'active',
            'uuid' => $uuid,
            'logo' => 'logos/9a441423-6b9d-4e01-a09e-100c0f3925aa_330.png',
            'icon_logo' => 'logos/9a441423-6b9d-4e01-a09e-100c0f3925aa_icon_650.png',
        ]);
    }
}
