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
        Schema::create('custom_report_configurations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->foreignId('custom_report_id')->constrained()->onDelete('cascade');
            $table->string('key'); // e.g. "category_ids"
            $table->text('value'); // Stored as JSON string, CSV, or plain value
            $table->string('value_type')->nullable(); // e.g. json, string, int (for clarity/debugging)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_report_configurations');
    }
};
