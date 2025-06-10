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
        Schema::table('budget_allocations', function (Blueprint $table) {
             // Added Columns
            $table->foreignId('budget_allocation_period_id')
                ->nullable()
                ->constrained('budget_allocation_periods')
                ->onDelete('cascade');
            $table->enum('weekday', [
                'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'
            ])->nullable();

            // Drop Columns
            $table->dropColumn('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budget_allocations', function (Blueprint $table) {
            $table->dropForeign('budget_allocation_period_id');
            $table->dropColumn('weekday');
            $table->enum('status', [
                'draft', 'active', 'received',
            ])->nullable();
        });
    }
};
