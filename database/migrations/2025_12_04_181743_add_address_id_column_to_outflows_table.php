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
        Schema::table('payment_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->nullable();
        });

        Schema::table('cash_advances', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->nullable();
        });

        Schema::table('project_cash_advances', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->nullable();
        });

        Schema::table('budget_allocation_periods', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->nullable();
        });

        Schema::table('budget_allocations', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_requests', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });

        Schema::table('cash_advances', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });

        Schema::table('project_cash_advances', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });

        Schema::table('budget_allocation_periods', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });

        Schema::table('budget_allocations', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });
    }
};
