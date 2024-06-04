<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\SalesOrder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InflowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organization = env('SEEDER_ORGANIZATION', 1);
        //First create 10 entries for 10 Customer
        SalesOrder::factory()->count(10)->organization($organization)->create();
        Invoice::factory()->count(10)->organization($organization)->create();
        AcknowledgementReceipt::factory()->count(10)->organization($organization)->create();
        OtherInflow::factory()->count(10)->organization($organization)->create();
        dump('Done first 10 entries');

        // Chunk of Entries after 10 entries
        SalesOrder::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Sales Order');
        Invoice::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Invoice');
        AcknowledgementReceipt::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Acknowledgement Receipt');
        // OtherInflow::factory()->count(100)->organization($organization)->create();
    }
}
