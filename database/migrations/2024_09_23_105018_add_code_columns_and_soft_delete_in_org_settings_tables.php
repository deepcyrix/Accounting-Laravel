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
        Schema::table('payment_terms', function (Blueprint $table) {
            $table->string('code');
            $table->softDeletes();
        });

        Schema::table('signatories', function (Blueprint $table) {
            $table->string('code');
        });

        Schema::table('default_signatories', function (Blueprint $table) {
            $table->string('code');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_terms', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->dropSoftDeletes();
        });

        Schema::table('signatories', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->dropSoftDeletes();
        });

        Schema::table('default_signatories', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->dropSoftDeletes();
        });
    }
};
