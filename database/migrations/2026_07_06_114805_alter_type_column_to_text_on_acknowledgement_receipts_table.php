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
            ALTER TABLE acknowledgement_receipts
            MODIFY COLUMN type TEXT
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE acknowledgement_receipts
            MODIFY COLUMN type ENUM(
                'Guarantee Deposit',
                'Downpayment',
                'Customer Deposit',
                'Border Payments',
                'Rental'
            )
        ");
    }
};
