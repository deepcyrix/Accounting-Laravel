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
            $table->string('received_from')->nullable();
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->string('received_from')->nullable();
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->string('received_from')->nullable();
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->string('received_from')->nullable();
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->string('received_from')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('received_from');
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->dropColumn('received_from');
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('received_from');
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->dropColumn('received_from');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn('received_from');
        });
    }
};
