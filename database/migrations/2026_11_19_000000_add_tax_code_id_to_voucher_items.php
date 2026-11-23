<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $itemTables = [
            'cash_items' => ['cash_vouchers', 'cash_voucher_id'],
            'check_items' => ['check_vouchers', 'check_voucher_id'],
            'petty_cash_items' => ['petty_cash_vouchers', 'petty_cash_voucher_id'],
            'telex_items' => ['telex_vouchers', 'telex_voucher_id'],
            'generic_items' => ['vouchers', 'voucher_id'],
        ];

        foreach ($itemTables as $itemTable => [$voucherTable, $voucherForeignKey]) {
            Schema::table($itemTable, function (Blueprint $table) {
                // Tax codes are stored on another connection, so a database FK is not possible.
                $table->unsignedBigInteger('tax_code_id')->nullable()->after('vat_type');
            });

            DB::table($itemTable)
                ->join($voucherTable, "{$voucherTable}.id", '=', "{$itemTable}.{$voucherForeignKey}")
                ->whereNotNull("{$voucherTable}.tax_code_id")
                ->update(["{$itemTable}.tax_code_id" => DB::raw("{$voucherTable}.tax_code_id")]);
        }
    }

    public function down(): void
    {
        foreach (['cash_items', 'check_items', 'petty_cash_items', 'telex_items', 'generic_items'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('tax_code_id');
            });
        }
    }
};
