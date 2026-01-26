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
        Schema::create('default_assignees', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index();
            $table->unsignedBigInteger('organization_id');

            $table->string('type')->nullable(); // e.g., 'approver', 'reviewer', 'endorser', etc.
            $table->boolean('enabled')->default(false);

            $table->string('document_type'); // e.g payment-requests, invoices etc. plural values
            $table->json('user_ids')->nullable();

            $table->unsignedBigInteger('creator_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('default_assignees');
    }
};
