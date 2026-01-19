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
        Schema::create('assignees', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index();
            $table->unsignedBigInteger('organization_id');

            $table->nullableMorphs('assigneable'); 

            $table->unsignedBigInteger('assignee_id');
            $table->unsignedBigInteger('creator_id');

            $table->timestamp('assigned_date')->nullable();
            $table->string('type')->nullable(); // e.g., 'approver', 'reviewer', 'endorser', etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignees');
    }
};
