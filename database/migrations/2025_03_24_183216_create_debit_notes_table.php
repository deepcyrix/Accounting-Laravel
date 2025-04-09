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
        Schema::create('debit_notes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedBigInteger('organization_id');
            $table->foreignId('invoice_id')->contrained('invoices');
            $table->date('date');
            $table->text('reason');
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('receiver_name');
            $table->string('receiver_address')->nullable();
            $table->string('issuer_first_name',255);
            $table->string('issuer_last_name');
            $table->string('issuer_title')->nullable();
            $table->string('issuer_organization')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->enum('amount_type', ['increase','decrease'])->default('decrease');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debit_notes');
    }
};
