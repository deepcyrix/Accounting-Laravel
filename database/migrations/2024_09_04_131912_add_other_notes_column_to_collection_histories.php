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
        Schema::table('collection_histories', function (Blueprint $table) {
            $table->string('other_notes')->nullable();
            $table->unsignedBigInteger('creator_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('collection_histories', function (Blueprint $table) {
            $table->dropColumn('other_notes');
            $table->dropColumn('creator_id');
        });
    }
};
