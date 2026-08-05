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
        Schema::create('discount_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_item_id')
                ->constrained('invoice_items')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->enum('type', ['percent', 'amount']);
            $table->string('document_type')->default('regular_discount');
            $table->decimal('amount', 20, 2)->default(0);
            $table->decimal('value', 20, 2)->nullable(); // For Percentages
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_items');
    }
};
