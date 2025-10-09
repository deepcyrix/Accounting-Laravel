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
        Schema::table('cash_items', function (Blueprint $table) {
            $table->string('vat_type')->default('VATable');
        });

        Schema::table('check_items', function (Blueprint $table) {
            $table->string('vat_type')->default('VATable');
        });

        Schema::table('petty_cash_items', function (Blueprint $table) {
            $table->string('vat_type')->default('VATable');
        });

        Schema::table('telex_items', function (Blueprint $table) {
            $table->string('vat_type')->default('VATable');
        });

        Schema::table('generic_items', function (Blueprint $table) {
            $table->string('vat_type')->default('VATable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_items', function (Blueprint $table) {
            $table->dropColumn('vat_type');
        });

        Schema::table('check_items', function (Blueprint $table) {
            $table->dropColumn('vat_type');
        });

        Schema::table('petty_cash_items', function (Blueprint $table) {
            $table->dropColumn('vat_type');
        });

        Schema::table('telex_items', function (Blueprint $table) {
            $table->dropColumn('vat_type');
        });

        Schema::table('generic_items', function (Blueprint $table) {
            $table->dropColumn('vat_type');
        });


    }
};
