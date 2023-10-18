<?php

namespace Database\Seeders;

use App\Models\Inflows\ServiceItem;
use App\Models\Inflows\ServiceItemBreakdown;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceItemsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ServiceItem::create([
            'organization_id' => 1,
            'project_id' => 1,
            'name' => 'Installer',
            'category' => 'service',
            'amount' => 140000,
            'unit' => 'months',
            'duration' => 3,
            'kind' => 'exvat',
            'vat_type' => 'VATable',
            'availability' => 'business hours',
            'description' => 'Installer Panel',
            'created_by' => 2,
            'modified_by' => 2
        ]);

        $s2 = ServiceItem::create([
            'organization_id' => 1,
            'project_id' => 2,
            'name' => 'Installer2',
            'category' => 'service2',
            'amount' => 150000,
            'unit' => 'hours',
            'duration' => 360,
            'kind' => 'exvat',
            'vat_type' => 'VATable',
            'availability' => 'business hours',
            'description' => 'Installer Panel',
            'created_by' => 2,
            'modified_by' => 2
        ]);

        $s2->breakdowns()->create(
            [
                'description' => 'Installer Panel',
                'qty' => '1'
            ],
            [
                'description' => 'Secret Panel',
                'qty' => 'LOT'
            ],
            [
                'description' => 'HOUSE AND?',
                'qty' => 'LOT!'
            ]
        );
    }
}
