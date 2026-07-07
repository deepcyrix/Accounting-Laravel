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
        DB::statement("
            ALTER TABLE payment_requests
            MODIFY COLUMN type ENUM('ca', 'pca', 're', 'ip', 'dr', 'tp') NOT NULL
        ");

        DB::statement("
            ALTER TABLE payment_requests
            MODIFY COLUMN purpose TEXT
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE payment_requests
            MODIFY COLUMN type ENUM('ca', 'pca', 're', 'ip', 'dr') NOT NULL
        ");

        DB::statement("
            ALTER TABLE payment_requests
            MODIFY COLUMN purpose VARCHAR(255)
        ");
    }
};
