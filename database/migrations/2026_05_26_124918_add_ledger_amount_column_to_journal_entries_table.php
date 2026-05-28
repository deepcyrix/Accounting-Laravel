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
            $table->decimal('ledger_amount', 20, 2)->default(0)->after('credit_amount');
        });

        Schema::table('journal_entry_lines', function (Blueprint $table) {
            $table->decimal('ledger_amount', 20, 2)->default(0)->after('credit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropColumn('ledger_amount');
        });

        Schema::table('journal_entry_lines', function (Blueprint $table){
            $table->dropColumn('ledger_amount');
        });
    }
};
