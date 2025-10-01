<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // dr => Disbursement Request
        Schema::table('payment_requests', function (Blueprint $table) {
            DB::statement("ALTER TABLE `payment_requests` MODIFY COLUMN `type` ENUM('ca', 'pca', 're', 'ip', 'dr') NULL");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_requests', function (Blueprint $table) {
            DB::statement("ALTER TABLE `payment_requests` MODIFY COLUMN `type` ENUM('ca', 'pca', 're', 'ip') NULL");
        });
    }
};
