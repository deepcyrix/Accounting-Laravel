<?php

namespace Database\Seeders;

use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\TelexVoucher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OutflowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organization = env('SEEDER_ORGANIZATION', 1);
        //First create 10 entries for 10 Vendor
        PaymentRequest::factory()->count(10)->organization($organization)->create();
        CashAdvance::factory()->count(10)->organization($organization)->create();
        ProjectCashAdvance::factory()->count(10)->organization($organization)->create();
        CashVoucher::factory()->count(10)->organization($organization)->create();
        CheckVoucher::factory()->count(10)->organization($organization)->create();
        PettyCashVoucher::factory()->count(10)->organization($organization)->create();
        TelexVoucher::factory()->count(10)->organization($organization)->create();
        BudgetAllocation::factory()->count(10)->organization($organization)->create();
        dump('Done first 10 entries');

        // Chunk of Entries after 10 entries
        PaymentRequest::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Payment Request');
        CashAdvance::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Cash Advance');
        ProjectCashAdvance::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Project Cash Advance');
        CashVoucher::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Cash Voucher');
        CheckVoucher::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Check Voucher');
        PettyCashVoucher::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Petty Cash Voucher');
        TelexVoucher::factory()->count(100)->organization($organization)->create();
        dump('Done 100 data of Telex Voucher');
        // BudgetAllocation::factory()->count(100)->organization($organization)->create();
    }
}
