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
        SalesOrder::all()->each(fn($a) => $a->delete());
        Invoice::all()->each(fn($a) => $a->delete());
        SalesOrder::all()->each(fn($a) => $a->forceDelete());
        Invoice::all()->each(fn($a) => $a->forceDelete());
        AcknowledgementReceipt::all()->each(fn($a) => $a->delete());
        AcknowledgementReceipt::all()->each(fn($a) => $a->forceDelete());
        OtherInflow::all()->each(fn($a) => $a->delete());
        OtherInflow::all()->each(fn($a) => $a->forceDelete());

        Activity::where('subject_type', 'App\Models\Inflows\Invoice')
            ->orWhere('subject_type', 'App\Models\Inflows\SalesOrder')
            ->orWhere('subject_type', 'App\Models\Inflows\AcknowledgementReceipt')
            ->orWhere('subject_type', 'App\Models\Inflows\OtherInflow')
            ->delete();

        SalesOrder::factory()->count(100)->create();
        Invoice::factory()->count(100)->create();
        AcknowledgementReceipt::factory()->count(100)->create();
        OtherInflow::factory()->count(100)->create();
    }
}
