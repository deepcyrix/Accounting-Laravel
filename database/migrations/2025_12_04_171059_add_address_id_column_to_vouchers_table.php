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
            $table->unsignedBigInteger('address_id')->nullable();
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->nullable();
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->nullable();
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->nullable();
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });
    }
};
