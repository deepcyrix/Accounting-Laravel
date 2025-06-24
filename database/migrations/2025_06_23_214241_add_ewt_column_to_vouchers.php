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
            $table->decimal('ewt', 20, 2)->default(0);
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->decimal('ewt', 20, 2)->default(0);
        });
        
        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->decimal('ewt', 20, 2)->default(0);
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->decimal('ewt', 20, 2)->default(0);
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->decimal('ewt', 20, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('ewt');
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->dropColumn('ewt');
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('ewt');
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->dropColumn('ewt');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn('ewt');
        });
    }
};
