<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // INFLOWS
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('acknowledgement_receipts', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('other_inflows', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        // OUTFLOWS
        Schema::table('payment_requests', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('cash_advances', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('project_cash_advances', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        Schema::table('budget_allocations', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });

        // BANKING
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->string('code_optional')->nullable()->after('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // INFLOWS
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });
        
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('acknowledgement_receipts', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('other_inflows', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        // OUTFLOWS
        Schema::table('payment_requests', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('cash_advances', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('project_cash_advances', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        Schema::table('budget_allocations', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });

        // BANKING
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->dropColumn('code_optional');
        });
    }
};
