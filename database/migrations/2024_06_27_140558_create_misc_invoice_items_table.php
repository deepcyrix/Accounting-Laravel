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
        Schema::create('misc_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->string('item')->nullable();
            $table->text('description')->nullable();
            $table->string('unit_cost')->nullable();
            //for service item based
            $table->unsignedBigInteger('service_item_id')->nullable();
            $table->string('vat_type')->nullable(); //vat, vatz, vatx, nvat
            $table->text('notes')->nullable();
            $table->decimal('qty', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('misc_invoice_items');
    }
};
