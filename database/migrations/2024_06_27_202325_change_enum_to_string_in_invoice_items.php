<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ChangeEnumToStringInInvoiceItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Change the column type using raw SQL
        DB::statement("ALTER TABLE invoice_items MODIFY COLUMN vat_type VARCHAR(255)");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert the column type back to enum using raw SQL
        DB::statement("ALTER TABLE invoice_items MODIFY COLUMN vat_type ENUM('VATable', 'VAT Zero_Rated', 'VAT Exempt')");
    }
}
