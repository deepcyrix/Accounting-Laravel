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
            $table->string('vat_category')->nullable()->after('credit_amount');
            $table->string('deductibility')->nullable()->after('vat_category');
            $table->date('tax_date')->nullable()->after('deductibility');
            $table->string('supporting_document')->nullable()->after('tax_date');
            $table->enum('vat_quarter_filled', ['q1', 'q2', 'q3', 'q4'])->nullable()->after('supporting_document');
            $table->enum('itr_quarter', ['q1', 'q2', 'q3', 'q4'])->nullable()->after('vat_quarter_filled');
            $table->enum('ewt_quarter', ['q1', 'q2', 'q3', 'q4'])->nullable()->after('itr_quarter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropColumn(['vat_category', 'deductibility', 'tax_date', 'supporting_document', 'vat_quarter_filled', 'itr_quarter', 'ewt_quarter']);
        });
    }
};
