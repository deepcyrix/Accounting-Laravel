<?php

namespace Database\Seeders;

use App\Models\DefaultSignatory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DefaultSignatoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DefaultSignatory::create([
            'organization_id' => 1,
            'document_type' => 'acknowledgement-receipts',
            'title' => 'Prepared By',
            'name' => 'Cyrix Joshua B. Corpuz',
            'position' => 'Associate Consultant',
            'level' => 1
        ]);

        DefaultSignatory::create([
            'organization_id' => 1,
            'document_type' => 'acknowledgement-receipts',
            'title' => 'Reviewed By',
            'name' => 'Mira Jhontana C. Reyes',
            'position' => 'Assistant Manager',
            'level' => 2
        ]);

        DefaultSignatory::create([
            'organization_id' => 1,
            'document_type' => 'acknowledgement-receipts',
            'title' => 'Approved By',
            'name' => 'Ricky Dela Cruz',
            'position' => 'Manager',
            'level' => 3
        ]);
    }
}
