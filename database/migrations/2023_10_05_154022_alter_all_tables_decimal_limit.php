<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cash_advances', function (Blueprint $table) {
            $table->decimal('budget_amt', 15, 2)->default(0)->change();
            $table->decimal('actual_amt', 15, 2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('liquidations', function (Blueprint $table) {
            $table->decimal('budget_amt', 15, 2)->default(0)->change();
            $table->decimal('actual_amt', 15, 2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
            $table->decimal('input_tax', 15, 2)->default(0)->change();
        });

        Schema::table('payment_request_items', function (Blueprint $table) {
            $table->decimal('amt', 15, 2)->default(0)->change();
            $table->decimal('input_tax', 15, 2)->default(0)->change();
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->decimal('qty', 15, 2)->default(0)->change();
            $table->decimal('unit_cost', 15, 2)->nullable()->change();
            $table->decimal('amount', 15, 2)->nullable()->change();
        });

        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 15, 2)->default(0)->change();
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 15, 2)->default(0)->change();
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 15, 2)->default(0)->change();
            $table->decimal('total_debit', 15, 2)->nullable()->change();
            $table->decimal('total_credit', 15, 2)->nullable()->change();
        });

        Schema::table('cash_items', function (Blueprint $table) {
            $table->decimal('amt', 15, 2)->default(0)->change();
        });

        Schema::table('petty_cash_items', function (Blueprint $table) {
            $table->decimal('amt', 15, 2)->default(0)->change();
        });

        Schema::table('check_items', function (Blueprint $table) {
            $table->decimal('amt', 15, 2)->default(0)->change();
        });

        Schema::table('project_cash_advances', function (Blueprint $table) {
            $table->decimal('budget_amt', 15, 2)->default(0)->change();
            $table->decimal('actual_amt', 15, 2)->nullable()->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('project_liquidations', function (Blueprint $table) {
            $table->decimal('budget_amt', 15, 2)->default(0)->change();
            $table->decimal('actual_amt', 15, 2)->nullable()->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
            $table->decimal('input_tax', 15, 2)->default(0)->change();
        });

        Schema::table('acknowledgement_receipts', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->decimal('qty',15,2)->default(0)->change();
            $table->decimal('subtotal',15,2)->nullable()->change();
        });

        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->decimal('withdrawal',15,2)->nullable()->change();
            $table->decimal('deposit',15,2)->nullable()->change();
            $table->decimal('vat_input',15,2)->nullable()->change();
            $table->decimal('vat_output',15,2)->nullable()->change();
            $table->decimal('balance',15,2)->default(0)->change();
        });

        Schema::table('bank_balances', function (Blueprint $table) {
            $table->decimal('balance',15,2)->default(0)->change();
        });

        Schema::table('reimbursements', function (Blueprint $table) {
            $table->decimal('cash_reimbursed',15,2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('cash_returns', function (Blueprint $table) {
            $table->decimal('cash_returned',15,2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('project_cash_returns', function (Blueprint $table) {
            $table->decimal('cash_returned',15,2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('project_reimbursements', function (Blueprint $table) {
            $table->decimal('cash_reimbursed',15,2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('budget_allocations', function (Blueprint $table) {
            $table->decimal('total_amt',15,2)->default(0)->change();
        });

        Schema::table('allocation_items', function (Blueprint $table) {
            $table->decimal('approx_amt',15,2)->default(0)->change();
        });

        Schema::table('other_inflows', function (Blueprint $table) {
            $table->decimal('total_expected_amt')->default(0)->change();
        });

        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->decimal('withdrawal',15,2)->nullable()->change();
            $table->decimal('deposit',15,2)->nullable()->change();
            $table->decimal('vat_input',15,2)->nullable()->change();
            $table->decimal('vat_output',15,2)->nullable()->change();
            $table->decimal('balance',15,2)->default(0)->change();
        });

        Schema::table('fund_balances', function (Blueprint $table) {
            $table->decimal('balance',15,2)->default(0)->change();
        });

        Schema::table('collection_histories', function (Blueprint $table) {
            $table->decimal('amount',15,2)->default(0)->change();
        });

        Schema::table('payment_breakdowns', function (Blueprint $table) {
            $table->decimal('cgne', 15, 2)->default(0)->change(); //vat sales
            $table->decimal('cge', 15, 2)->default(0)->change();
            $table->decimal('dpg', 15, 2)->default(0)->change();
            $table->decimal('ig', 15, 2)->default(0)->change();
            $table->decimal('dps', 15, 2)->default(0)->change();
            $table->decimal('srn', 15, 2)->default(0)->change();
            $table->decimal('oth', 15, 2)->default(0)->change();
            $table->decimal('total_purchases', 15, 2)->default(0)->change();
            $table->decimal('cgne_it', 15, 2)->default(0)->change(); //vat sales
            $table->decimal('cge_it', 15, 2)->default(0)->change();
            $table->decimal('dpg_it', 15, 2)->default(0)->change();
            $table->decimal('ig_it', 15, 2)->default(0)->change();
            $table->decimal('dps_it', 15, 2)->default(0)->change();
            $table->decimal('srn_it', 15, 2)->default(0)->change();
            $table->decimal('oth_it', 15, 2)->default(0)->change();
            $table->decimal('total_taxes', 15, 2)->default(0)->change();
            $table->decimal('grand_total', 15, 2)->default(0)->change();
            $table->decimal('ewt_amt', 15, 2)->default(0)->change();
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt',15,2)->defualt(0)->change();
        });

        Schema::table('telex_items', function (Blueprint $table) {
            $table->decimal('amt',15,2)->defualt(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cash_advances', function (Blueprint $table) {
            $table->decimal('budget_amt', 10, 2)->default(0);
            $table->decimal('actual_amt', 10, 2)->default(0);
            $table->decimal('variance_value', 10, 2)->nullable();
        });

        Schema::table('liquidations', function (Blueprint $table) {
            $table->decimal('budget_amt', 10, 2)->default(0);
            $table->decimal('actual_amt', 10, 2)->default(0);
            $table->decimal('variance_value', 10, 2)->nullable();
            $table->decimal('input_tax', 10, 2)->default(0);
        });

        Schema::table('payment_request_items', function (Blueprint $table) {
            $table->decimal('amt', 10, 2)->default(0);
            $table->decimal('input_tax', 10, 2)->default(0);
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->decimal('amount', 10, 2)->default(0);
        });

        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->decimal('qty', 10, 2)->default(0);
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('amount', 10, 2)->nullable();
        });

        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 10, 2)->default(0);
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 10, 2)->default(0);
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 10, 2)->default(0);
            $table->decimal('total_debit', 10, 2)->nullable();
            $table->decimal('total_credit', 10, 2)->nullable();
        });

        Schema::table('cash_items', function (Blueprint $table) {
            $table->decimal('amt', 10, 2)->default(0);
        });

        Schema::table('petty_cash_items', function (Blueprint $table) {
            $table->decimal('amt', 10, 2)->default(0);
        });

        Schema::table('check_items', function (Blueprint $table) {
            $table->decimal('amt', 10, 2)->default(0);
        });

        Schema::table('project_cash_advances', function (Blueprint $table) {
            $table->decimal('budget_amt', 10, 2)->default(0);
            $table->decimal('actual_amt', 10, 2)->nullable();
            $table->decimal('variance_value', 10, 2)->nullable();
        });

        Schema::table('project_liquidations', function (Blueprint $table) {
            $table->decimal('budget_amt', 10, 2)->default(0);
            $table->decimal('actual_amt', 10, 2)->nullable();
            $table->decimal('variance_value', 10, 2)->nullable();
            $table->decimal('input_tax', 10, 2)->default(0);
        });

        // Schema::table('acknowledgement_receipts', function (Blueprint $table) {
        //     $table->decimal('amount',10,2)->default(0);
        // });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->decimal('qty',10,2)->default(0);
            $table->decimal('subtotal',10,2)->nullable();
        });

        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->decimal('withdrawal',10,2)->nullable();
            $table->decimal('deposit',10,2)->nullable();
            $table->decimal('vat_input',10,2)->nullable();
            $table->decimal('vat_output',10,2)->nullable();
            $table->decimal('balance',10,2)->default(0);
        });

        Schema::table('bank_balances', function (Blueprint $table) {
            $table->decimal('balance',10,2)->default(0);
        });

        Schema::table('reimbursements', function (Blueprint $table) {
            $table->decimal('cash_reimbursed',10,2)->default(0);
            $table->decimal('variance_value', 10, 2)->nullable();
        });

        Schema::table('cash_returns', function (Blueprint $table) {
            $table->decimal('cash_returned',10,2)->default(0);
            $table->decimal('variance_value', 10, 2)->nullable();
        });

        Schema::table('project_cash_returns', function (Blueprint $table) {
            $table->decimal('cash_returned',10,2)->default(0);
            $table->decimal('variance_value', 10, 2)->nullable();
        });

        Schema::table('project_reimbursements', function (Blueprint $table) {
            $table->decimal('cash_reimbursed',10,2)->default(0);
            $table->decimal('variance_value', 10, 2)->nullable();
        });

        Schema::table('budget_allocations', function (Blueprint $table) {
            $table->decimal('total_amt',10,2)->default(0);
        });

        Schema::table('allocation_items', function (Blueprint $table) {
            $table->decimal('approx_amt',10,2)->default(0);
        });

        Schema::table('other_inflows', function (Blueprint $table) {
            $table->decimal('total_expected_amt')->default(0);
        });

        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->decimal('withdrawal',10,2)->nullable();
            $table->decimal('deposit',10,2)->nullable();
            $table->decimal('vat_input',10,2)->nullable();
            $table->decimal('vat_output',10,2)->nullable();
            $table->decimal('balance',10,2)->default(0);
        });

        Schema::table('fund_balances', function (Blueprint $table) {
            $table->decimal('balance',10,2)->default(0);
        });

        Schema::table('collection_histories', function (Blueprint $table) {
            $table->decimal('amount',10,2)->default(0);
        });

        Schema::table('payment_breakdowns', function (Blueprint $table) {
            $table->decimal('cgne', 10, 2)->default(0); //vat sales
            $table->decimal('cge', 10, 2)->default(0);
            $table->decimal('dpg', 10, 2)->default(0);
            $table->decimal('ig', 10, 2)->default(0);
            $table->decimal('dps', 10, 2)->default(0);
            $table->decimal('srn', 10, 2)->default(0);
            $table->decimal('oth', 10, 2)->default(0);
            $table->decimal('total_purchases', 10, 2)->default(0);
            $table->decimal('cgne_it', 10, 2)->default(0); //vat sales
            $table->decimal('cge_it', 10, 2)->default(0);
            $table->decimal('dpg_it', 10, 2)->default(0);
            $table->decimal('ig_it', 10, 2)->default(0);
            $table->decimal('dps_it', 10, 2)->default(0);
            $table->decimal('srn_it', 10, 2)->default(0);
            $table->decimal('oth_it', 10, 2)->default(0);
            $table->decimal('total_taxes', 10, 2)->default(0);
            $table->decimal('grand_total', 10, 2)->default(0);
            $table->decimal('ewt_amt', 10, 2)->default(0);
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt',10,2)->defualt(0);
        });

        Schema::table('telex_items', function (Blueprint $table) {
            $table->decimal('amt',10,2)->defualt(0);
        });
    }
};
