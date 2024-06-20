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
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
        });

        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->decimal('qty', 20, 2)->default(0)->change();
            $table->decimal('unit_cost', 20, 2)->nullable()->change();
            $table->decimal('amount', 20, 2)->nullable()->change();
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('exvat', 20, 2)->default(0)->change();

            //incvat
            $table->decimal('vatable', 20, 2)->default(0)->change();
            $table->decimal('vatz', 20, 2)->default(0)->change();
            $table->decimal('vatx', 20, 2)->default(0)->change();

            //progress billing
            $table->decimal('ptd', 20, 2)->default(0)->change();
            $table->decimal('balance', 20, 2)->default(0)->change(); //totaldue

            //common
            $table->decimal('subtotal', 20, 2)->default(0)->change();
            $table->decimal('vat', 20, 2)->default(0)->change();
            $table->decimal('total', 20, 2)->default(0)->change();
            $table->decimal('ewt', 20, 2)->default(0)->change();
            $table->decimal('subtotal_sales', 20, 2)->default(0)->change();
            $table->decimal('total_lewt', 20, 2)->default(0)->change();
            $table->decimal('discount', 20, 2)->default(0)->change();
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->decimal('qty', 20, 2)->default(0)->change();
            $table->decimal('subtotal', 20, 2)->nullable()->change();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
            $table->decimal('exvat', 20, 2)->default(0)->change();
            $table->decimal('vat', 20, 2)->default(0)->change();
        });

        Schema::table('contract_terms', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
        });

        Schema::table('service_items', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
        });

        Schema::table('collection_history_invoice', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
        });

        Schema::table('collection_histories', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
            $table->decimal('credit', 20, 2)->default(0)->change();
        });

        Schema::table('discounts', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
        });

        Schema::table('acknowledgement_receipts', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
        });

        Schema::table('other_inflows', function (Blueprint $table) {
            $table->decimal('total_expected_amt', 20, 2)->default(0)->change();
        });

        Schema::table('other_inflow_items', function (Blueprint $table) {
            $table->decimal('expected_amt', 20, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->decimal('qty', 15, 2)->default(0)->change();
            $table->decimal('unit_cost', 15, 2)->nullable()->change();
            $table->decimal('amount', 15, 2)->nullable()->change();
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('exvat', 15, 2)->default(0)->change();

            //incvat
            $table->decimal('vatable', 15, 2)->default(0)->change();
            $table->decimal('vatz', 15, 2)->default(0)->change();
            $table->decimal('vatx', 15, 2)->default(0)->change();

            //progress billing
            $table->decimal('ptd', 15, 2)->default(0)->change();
            $table->decimal('balance', 15, 2)->default(0)->change(); //totaldue

            //common
            $table->decimal('subtotal', 15, 2)->default(0)->change();
            $table->decimal('vat', 15, 2)->default(0)->change();
            $table->decimal('total', 15, 2)->default(0)->change();
            $table->decimal('ewt', 15, 2)->default(0)->change();
            $table->decimal('subtotal_sales', 15, 2)->default(0)->change();
            $table->decimal('total_lewt', 15, 2)->default(0)->change();
            $table->decimal('discount', 15, 2)->default(0)->change();
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->decimal('qty', 15, 2)->default(0)->change();
            $table->decimal('subtotal', 15, 2)->nullable()->change();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
            $table->decimal('exvat', 15, 2)->default(0)->change();
            $table->decimal('vat', 15, 2)->default(0)->change();
        });

        Schema::table('contract_terms', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('service_items', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('collection_history_invoice', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('collection_histories', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
            $table->decimal('credit', 15, 2)->default(0)->change();
        });

        Schema::table('discounts', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('acknowledgement_receipts', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('other_inflows', function (Blueprint $table) {
            $table->decimal('total_expected_amt', 15, 2)->default(0)->change();
        });

        Schema::table('other_inflow_items', function (Blueprint $table) {
            $table->decimal('expected_amt', 15, 2)->default(0)->change();
        });
    }
};
