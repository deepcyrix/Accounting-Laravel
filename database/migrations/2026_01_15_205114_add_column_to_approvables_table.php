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
        Schema::table('approvables', function (Blueprint $table) {
            $table->string('type')->after('approvable_id')->nullable(); // "e.g., 'approver', 'reviewer', 'endorser', etc.";
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('approvables', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
