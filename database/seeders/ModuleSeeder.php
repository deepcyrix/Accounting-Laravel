<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Verb;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $verbs = Verb::pluck('id')->map(fn ($id) => (int) $id)->unique()->values();

        $moduleNames = [
            // Core Modules
            'Address',
            'Role',
            'Permission',
            'Module',
            'Organization',
            'User',
            'Approver',
            'Category',
            // Management Modules
            'Masterlist',
            'Project',
            'Customer',
            'Vendor',
            'Service Item',
            'Product Item',
            // Inflow Modules
            'Sales Order',
            'Job Order',
            'Sales Invoice',
            'Service Invoice',
            'Progress Billing Invoice',
            'Acknowledgment Receipt',
            'Other Inflow',
            // Outflow Modules
            'Payment Request',
            'Cash Advance',
            'Project Cash Advance',
            'Cash Voucher',
            'Check Voucher',
            'Petty Cash Voucher',
            'Budget Allocation',
            'Telex Voucher',
            'Voucher',
            'SLI Transaction',
            // Bank Modules
            'Bank Account',
            'Bank Transaction',
            // Fund Modules
            'Custodian',
            'Fund Account',
            'Fund Transaction',
            // Report Modules
            'Cash Position',
            'Rolling Cash Forecast',
            'Aging Report',
            'Arc Report',
            'Overpayment',
            'Scenario Analysis',
            'Expense Summary',
            'Sales Detail',
            'Sales Recon',
            'Sales Summary',
            'CWT Summary',
            'Payment Listing',
            'Collection Summary',
            'Cash Flow Summary',
            'Accounts Payable Aging Report',
            // Journal Modules
            'Manual Journal',
            'Cash Disbursement Journal',
            'Purchase Journal',
            'Cash Receipt Journal',
            'Sales Journal',
            'General Ledger Summary',
            'Trial Balance',
            'Journal Entry',
            'Chart Of Account',
        ];

        $moduleNames = array_values(array_unique($moduleNames));

        foreach ($moduleNames as $moduleName) {
            $module = Module::firstOrCreate(['name' => $moduleName]);
            $module->verbs()->syncWithoutDetaching($verbs->all());
        }
    }
}
