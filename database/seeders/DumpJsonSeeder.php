<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Justinkekeocha\DatabaseDump\Facades\DatabaseDump;
use Illuminate\Database\Seeder;

class DumpJsonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dump = DatabaseDump::getLatestDump();

        // $this->command->outputComponents()->info("Using dump: $dump->dumpFilePath");

        $dumpTables =  $dump->getDumpTables();
        // foreach($dumpTables->dumpTables as $table){
        //     if ($table['name'] == 'migrations' || $table['name'] == 'model_has_roles' || $table['name'] == 'role_has_permissions') {
        //         continue; // Skip this iteration and move to the next one
        //     }
        //     DatabaseDump::getLatestDump()->getDumpTables()->getTableData($table['name'])->seed();
        // }

        //INFLOWS
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('sales_orders')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('sales_order_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('customers')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('invoices')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('projects')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('acknowledgement_receipts')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('invoice_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('item_breakdowns')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('downpayments')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('addresses')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('other_inflows')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('collection_histories')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('status_flags')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('other_inflow_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('order_item_breakdowns')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('service_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('product_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('service_item_breakdowns')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('product_item_breakdowns')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('contract_files')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('project_collections')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('collection_history_invoice')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('discounts')->seed();

        //OUTFLOWS
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('cash_advances')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('liquidations')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('payment_requests')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('payment_request_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('cash_vouchers')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('petty_cash_vouchers')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('check_vouchers')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('cash_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('petty_cash_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('check_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('project_cash_advances')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('project_liquidations')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('reimbursements')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('cash_returns')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('project_cash_returns')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('project_reimbursements')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('vendors')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('budget_allocations')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('allocation_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('payment_breakdowns')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('telex_vouchers')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('telex_items')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('contract_terms')->seed();
        

        //BANKING
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('bank_accounts')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('bank_statements')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('bank_transactions')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('bank_balances')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('transaction_statuses')->seed();

        //FUNDING
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('custodians')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('fund_accounts')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('fund_transactions')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('fund_balances')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('fund_statements')->seed();
        

        //CORE
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('activity_log')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('api_logs')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('account_types')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('sessions')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('modules')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('module_perspective')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('media_files')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('devices')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('signatories')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('default_signatories')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('conversion_rates')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('job_batches')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('account_statements')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('overpayments')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('arcs')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('approvers')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('moneyables')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('notifications')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('oauth_access_tokens')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('oauth_auth_codes')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('oauth_clients')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('oauth_personal_access_clients')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('oauth_refresh_tokens')->seed();
        
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('password_histories')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('personal_access_tokens')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('queue_monitor')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('telescope_entries')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('telescope_entries_tags')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('telescope_monitoring')->seed();
        
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('roles')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('permissions')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('role_has_permissions')->seed();
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('model_has_roles')->seed();

        //OTHERS
        DatabaseDump::getLatestDump()->getDumpTables()->getTableData('export_requests')->seed();

        $this->command->info('done seeding..');
    }
}
