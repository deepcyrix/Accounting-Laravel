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
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->string('recon_status')->default('unreconciled');
            $table->string('data_source')->default('manual');
            $table->decimal('conversion_rate', '20','2')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->dropColumn('recon_status');
            $table->dropColumn('data_source');
            $table->dropColumn('conversion_rate');
        });
    }
};
