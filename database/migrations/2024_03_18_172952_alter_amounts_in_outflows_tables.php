<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cash_advances', function (Blueprint $table) {
            $table->decimal('budget_amt', 20, 2)->default(0)->change();
            $table->decimal('actual_amt', 20, 2)->default(0)->change();
            $table->decimal('variance_value', 20, 2)->nullable()->change();
        });

        Schema::table('liquidations', function (Blueprint $table) {
            $table->decimal('budget_amt', 20, 2)->default(0)->change();
            $table->decimal('actual_amt', 20, 2)->nullable()->change();
            $table->decimal('variance_value', 20, 2)->nullable()->change();
            $table->decimal('input_tax', 20, 2)->default(0)->change();
        });

        Schema::table('payment_requests', function (Blueprint $table) {
            $table->decimal('total_amt', 20, 2)->default(0)->change();
        });

        Schema::table('payment_request_items', function (Blueprint $table) {
            $table->decimal('amt', 20, 2)->default(0)->change();
            $table->decimal('input_tax', 20, 2)->default(0)->change();
        });

        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 20, 2)->default(0)->change();
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 20, 2)->default(0)->change();
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 20, 2)->default(0)->change();
            $table->decimal('total_debit', 20, 2)->nullable()->change();
            $table->decimal('total_credit', 20, 2)->nullable()->change();
        });

        Schema::table('cash_items', function (Blueprint $table) {
            $table->decimal('amt', 20, 2)->default(0)->change();
        });

        Schema::table('petty_cash_items', function (Blueprint $table) {
            $table->decimal('amt', 20, 2)->default(0)->change();
        });

        Schema::table('check_items', function (Blueprint $table) {
            $table->decimal('amt', 20, 2)->default(0)->change();
        });

        Schema::table('project_cash_advances', function (Blueprint $table) {
            $table->decimal('budget_amt', 20, 2)->default(0)->change();
            $table->decimal('actual_amt', 20, 2)->nullable()->change();
            $table->decimal('variance_value', 20, 2)->nullable()->change();
        });

        Schema::table('project_liquidations', function (Blueprint $table) {
            $table->decimal('budget_amt', 20, 2)->default(0)->change();
            $table->decimal('actual_amt', 20, 2)->nullable()->change();
            $table->decimal('variance_value', 20, 2)->nullable()->change();
            $table->decimal('input_tax', 20, 2)->default(0)->change();
        });

        Schema::table('reimbursements', function (Blueprint $table) {
            $table->decimal('cash_reimbursed', 20, 2)->default(0)->change();
            $table->decimal('variance_value', 20, 2)->nullable()->change();
        });

        Schema::table('cash_returns', function (Blueprint $table) {
            $table->decimal('cash_returned', 20, 2)->default(0)->change();
            $table->decimal('variance_value', 20, 2)->nullable()->change();
        });

        Schema::table('project_cash_returns', function (Blueprint $table) {
            $table->decimal('cash_returned', 20, 2)->default(0)->change();
            $table->decimal('variance_value', 20, 2)->nullable()->change();
        });

        Schema::table('project_reimbursements', function (Blueprint $table) {
            $table->decimal('cash_reimbursed', 20, 2)->default(0)->change();
            $table->decimal('variance_value', 20, 2)->nullable()->change();
        });

        Schema::table('budget_allocations', function (Blueprint $table) {
            $table->decimal('total_amt', 20, 2)->default(0)->change();
        });

        Schema::table('allocation_items', function (Blueprint $table) {
            $table->decimal('approx_amt', 20, 2)->default(0)->change();
        });

        Schema::table('payment_breakdowns', function (Blueprint $table) {
            $table->decimal('cgne', 20, 2)->default(0)->change(); //vat sales
            $table->decimal('cge', 20, 2)->default(0)->change();
            $table->decimal('dpg', 20, 2)->default(0)->change();
            $table->decimal('ig', 20, 2)->default(0)->change();
            $table->decimal('dps', 20, 2)->default(0)->change();
            $table->decimal('srn', 20, 2)->default(0)->change();
            $table->decimal('oth', 20, 2)->default(0)->change();
            $table->decimal('total_purchases', 20, 2)->default(0)->change();
            $table->decimal('cgne_it', 20, 2)->default(0)->change(); //vat sales
            $table->decimal('cge_it', 20, 2)->default(0)->change();
            $table->decimal('dpg_it', 20, 2)->default(0)->change();
            $table->decimal('ig_it', 20, 2)->default(0)->change();
            $table->decimal('dps_it', 20, 2)->default(0)->change();
            $table->decimal('srn_it', 20, 2)->default(0)->change();
            $table->decimal('oth_it', 20, 2)->default(0)->change();
            $table->decimal('total_taxes', 20, 2)->default(0)->change();
            $table->decimal('grand_total', 20, 2)->default(0)->change();
            $table->decimal('ewt_amt', 20, 2)->default(0)->change();
            $table->decimal('total_lewt_amt', 20, 2)->default(0)->change();
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 20, 2)->default(0)->change();
        });

        Schema::table('telex_items', function (Blueprint $table) {
            $table->decimal('amt', 20, 2)->default(0)->change();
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
            $table->decimal('budget_amt', 15, 2)->default(0)->change();
            $table->decimal('actual_amt', 15, 2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('liquidations', function (Blueprint $table) {
            $table->decimal('budget_amt', 15, 2)->default(0)->change();
            $table->decimal('actual_amt', 15, 2)->nullable()->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
            $table->decimal('input_tax', 15, 2)->default(0)->change();
        });

        Schema::table('payment_requests', function (Blueprint $table) {
            $table->decimal('total_amt', 15, 2)->default(0)->change();
        });

        Schema::table('payment_request_items', function (Blueprint $table) {
            $table->decimal('amt', 15, 2)->default(0)->change();
            $table->decimal('input_tax', 15, 2)->default(0)->change();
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

        Schema::table('reimbursements', function (Blueprint $table) {
            $table->decimal('cash_reimbursed', 15, 2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('cash_returns', function (Blueprint $table) {
            $table->decimal('cash_returned', 15, 2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('project_cash_returns', function (Blueprint $table) {
            $table->decimal('cash_returned', 15, 2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('project_reimbursements', function (Blueprint $table) {
            $table->decimal('cash_reimbursed', 15, 2)->default(0)->change();
            $table->decimal('variance_value', 15, 2)->nullable()->change();
        });

        Schema::table('budget_allocations', function (Blueprint $table) {
            $table->decimal('total_amt', 15, 2)->default(0)->change();
        });

        Schema::table('allocation_items', function (Blueprint $table) {
            $table->decimal('approx_amt', 15, 2)->default(0)->change();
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
            $table->decimal('total_lewt_amt', 15, 2)->default(0)->change();
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->decimal('total_amt', 15, 2)->default(0)->change();
        });

        Schema::table('telex_items', function (Blueprint $table) {
            $table->decimal('amt', 15, 2)->default(0)->change();
        });
    }
};
