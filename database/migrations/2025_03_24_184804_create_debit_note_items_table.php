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
        Schema::create('debit_note_items', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedBigInteger('organization_id');
            $table->foreignId('invoice_id')->constrained('invoices');
            $table->foreignId('debit_note_id')->constrained('debit_notes');
            $table->string('item', 255)->nullable();
            $table->string('description', 255)->nullable();
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->decimal('total',15,2)->default(0);
            $table->string('quantity');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debit_note_items');
    }
};
