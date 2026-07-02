<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE acknowledgement_receipts
            MODIFY COLUMN type ENUM(
                'guarantee_deposit',
                'downpayment',
                'customer_deposit',
                'border_payments',
                'rental'
            )
        ");
    }

    public function down(): void
    {
        // Restore the previous enum values
        DB::statement("
            ALTER TABLE acknowledgement_receipts
            MODIFY COLUMN type ENUM(
                'guarantee_deposit',
                'downpayment'
            )
        ");
    }
};