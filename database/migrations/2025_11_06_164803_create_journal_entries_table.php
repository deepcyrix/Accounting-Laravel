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
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('code')->unique()->index();
            $table->unsignedBigInteger('project_id')->nullable();
            
            $table->text('description')->nullable();
            $table->date('journal_date');
            $table->date('posting_date')->nullable();
            $table->enum('posting_status', ['posted', 'unposted'])->default('unposted');
            $table->decimal('debit_amount', 20, 2)->default(0);
            $table->decimal('credit_amount', 20, 2)->default(0);

            $table->morphs('journable');
            $table->unsignedBigInteger('creator_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};
