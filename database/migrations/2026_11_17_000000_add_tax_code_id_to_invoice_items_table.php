<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            // Tax codes are stored on a separate database connection, so no FK can be declared here.
            $table->unsignedBigInteger('tax_code_id')->nullable()->after('vat_type');
        });

        DB::table('invoice_items')
            ->join('invoices', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->whereNotNull('invoices.tax_code_id')
            ->update(['invoice_items.tax_code_id' => DB::raw('invoices.tax_code_id')]);
    }

    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropColumn('tax_code_id');
        });
    }
};
