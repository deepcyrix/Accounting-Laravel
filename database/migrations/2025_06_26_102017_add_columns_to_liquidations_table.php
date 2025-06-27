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
        Schema::table('liquidations', function (Blueprint $table) {
            $table->enum('vat_category', [
                'domestic_purchase_of_goods',
                'domestic_purchase_of_services',
                'purchases_not_qualified_for_input_vat',
                'non_deductible'
            ])->nullable();
            $table->enum('deductibility', [
                'non_deductible',
                'deductible',
            ])->nullable();
        });

        Schema::table('project_liquidations', function (Blueprint $table) {
            $table->enum('vat_category', [
                'domestic_purchase_of_goods',
                'domestic_purchase_of_services',
                'purchases_not_qualified_for_input_vat',
                'non_deductible'
            ])->nullable();
            $table->enum('deductibility', [
                'non_deductible',
                'deductible',
            ])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('liquidations', function (Blueprint $table) {
            $table->dropColumn('vat_category');
            $table->dropColumn('deductibility');
        });

        Schema::table('liquidations', function (Blueprint $table) {
            $table->dropColumn('vat_category');
            $table->dropColumn('deductibility');
        });
    }
};