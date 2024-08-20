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
        Schema::create('email_histories', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedBigInteger('organization_id');
            $table->string('template');
            $table->string('subject');
            $table->json('receiver');
            $table->json('cc_receiver')->nullable();
            $table->json('bcc_receiver')->nullable();
            $table->dateTime('date');
            $table->foreignId('invoice_id')->constrained('invoices')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            $table->enum('status',[
                'success',
                'failed',
                'delivered',
                'sending',
            ])->default('sending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_histories');
    }
};
