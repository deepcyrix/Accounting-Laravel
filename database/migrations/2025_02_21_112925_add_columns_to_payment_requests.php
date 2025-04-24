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
            $table->decimal('ewt', 20, 2)->default(0);
            $table->year('ewt_year')->nullable(); // Year
            $table->string('ewt_quarter', 2)->nullable(); // Quarter (Q1, Q2, etc.)
            $table->date('ewt_period_start')->nullable(); // Period (date range)
            $table->date('ewt_period_end')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_requests', function (Blueprint $table) {
            $table->dropColumn('ewt');
            $table->dropColumn('ewt_year');
            $table->dropColumn('ewt_quarter');
            $table->dropColumn('ewt_period_start');
            $table->dropColumn('ewt_period_end');
        });
    }
};
