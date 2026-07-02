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
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->string('remarks')->nullable()->after('ewt_quarter');
            $table->string('expense_type')->nullable()->after('remarks');
            $table->date('receipt_date')->nullable()->after('expense_type');
            $table->string('or_number')->nullable()->after('receipt_date');
            $table->string('government_number')->nullable()->after('or_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropColumn('remarks');
            $table->dropColumn('expense_type');
            $table->dropColumn('receipt_date');
            $table->dropColumn('or_number');
            $table->dropColumn('government_number');
        });
    }
};
