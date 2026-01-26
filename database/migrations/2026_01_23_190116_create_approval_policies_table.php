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
        Schema::create('approval_policies', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index();
            $table->unsignedBigInteger('organization_id');

            $table->string('type')->nullable(); // e.g., 'approver', 'reviewer', 'endorser', etc.

            // Assignment limits
            $table->unsignedTinyInteger('min_assignable')->default(0);
            $table->unsignedTinyInteger('max_assignable')->nullable();

            // Completion rules
            $table->unsignedTinyInteger('required_count')->nullable();

            // Example: all / any / quorum
            $table->enum('completion_mode', ['all', 'any', 'quorum'])
                ->default('all');

            $table->string('document_type'); // e.g payment-requests, invoices etc. plural values

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_policies');
    }
};
