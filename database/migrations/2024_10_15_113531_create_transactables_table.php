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
        Schema::create('transactables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_transaction_id')
                ->constrained('bank_transactions')
                ->onDelete('cascade'); // BankTransaction foreign key
            $table->morphs('transactable');
            // $table->string('code')->unique()->index(); // Pivot column for code
            $table->decimal('outstanding_amount', 20, 2)->nullable();
            $table->decimal('allocated_amount', 20, 2)->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactables');
    }
};
