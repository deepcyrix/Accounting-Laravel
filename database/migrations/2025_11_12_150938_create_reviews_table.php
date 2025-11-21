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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index();
            $table->unsignedBigInteger('organization_id');

            $table->morphs('reviewable'); 

            $table->unsignedBigInteger('reviewer_id');
            $table->unsignedBigInteger('creator_id');

            $table->enum('decision', ['approved', 'rejected', 'needs_revision', 'comment'])->default('comment');
            $table->text('description')->nullable();

            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
