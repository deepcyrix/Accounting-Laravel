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
        Schema::create('custom_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('creator_id');

            $table->string('code')->unique()->index();
            $table->string('name'); // Report name (e.g. "Sales Summary")
            $table->string('slug'); // For identifying programmatically (e.g. "sales-summary")
            $table->string('label_name')->nullable(); // May used for Tabs

            $table->text('description')->nullable(); // Optional long-form description
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_reports');
    }
};
