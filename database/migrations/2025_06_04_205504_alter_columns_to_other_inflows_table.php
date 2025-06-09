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
        Schema::table('other_inflows', function (Blueprint $table) {
            // Added Columns
            $table->foreignId('other_inflow_period_id')
                ->nullable()
                ->constrained('other_inflow_periods')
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
        Schema::table('other_inflows', function (Blueprint $table) {
            $table->dropColumn('other_inflow_period_id');
            $table->dropColumn('weekday');
            $table->enum('status', [
                'draft', 'active', 'received',
            ]);
        });
    }
};
