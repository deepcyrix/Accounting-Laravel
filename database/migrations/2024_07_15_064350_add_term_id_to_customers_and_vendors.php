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
        Schema::table('customers', function (Blueprint $table) {
            $table->unsignedBigInteger('term_id')->nullable();
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->unsignedBigInteger('term_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('term_id');
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('term_id');
        });
    }
};
