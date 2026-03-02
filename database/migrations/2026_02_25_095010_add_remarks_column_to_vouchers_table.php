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
        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->text('remarks')->nullable();
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->text('remarks')->nullable();
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->text('remarks')->nullable();
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->text('remarks')->nullable();
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->text('remarks')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });
    }
};
