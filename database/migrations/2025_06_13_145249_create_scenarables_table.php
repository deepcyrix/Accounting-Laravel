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
        Schema::create('scenarables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scenario_report_id')->constrained()->onDelete('cascade');
            $table->morphs('scenarable'); // scenarable_id + scenarable_type
            $table->boolean('included')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scenarables');
    }
};
