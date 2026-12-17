<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE sli_transactions MODIFY taxable_month VARCHAR(10) NOT NULL');
        DB::table('sli_transactions')
            ->whereRaw("taxable_month REGEXP '^[0-9]{4}-(0[1-9]|1[0-2])$'")
            ->update(['taxable_month' => DB::raw("CONCAT(taxable_month, '-01')")]);

        Schema::table('sli_transactions', function (Blueprint $table) {
            $table->date('taxable_month')->change();
        });
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE sli_transactions MODIFY taxable_month CHAR(10) NOT NULL');
        DB::statement("UPDATE sli_transactions SET taxable_month = DATE_FORMAT(taxable_month, '%Y-%m')");
        DB::statement('ALTER TABLE sli_transactions MODIFY taxable_month CHAR(7) NOT NULL');
    }
};
