<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['cash_vouchers', 'check_vouchers', 'petty_cash_vouchers', 'telex_vouchers', 'vouchers'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->date('invoice_date')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['cash_vouchers', 'check_vouchers', 'petty_cash_vouchers', 'telex_vouchers', 'vouchers'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('invoice_date');
            });
        }
    }
};
