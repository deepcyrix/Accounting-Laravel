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
        Schema::table('bank_statements', function (Blueprint $table) {
            $table->foreignId('bank_transaction_id')
                ->nullable()
                ->constrained('bank_transactions')
                ->onUpdate('cascade')
                ->onDelete('cascade'); // BankTransaction foreign key
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_statements', function (Blueprint $table) {
            $table->dropForeign(['bank_transaction_id']);
        });
    }
};
