<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->decimal('subtotal', 15, 2)->default(0)->change();
        });
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('ptd', 15, 2)->default(0)->change();
            $table->decimal('balance', 15, 2)->default(0)->change();
            $table->decimal('subtotal', 15, 2)->default(0)->change();
            $table->decimal('total', 15, 2)->default(0)->change();
            $table->decimal('vatable', 15, 2)->default(0)->change();
            $table->decimal('vatz', 15, 2)->default(0)->change();
            $table->decimal('vatx', 15, 2)->default(0)->change();
            $table->decimal('vat', 15, 2)->default(0)->change();
            $table->decimal('exvat', 15, 2)->default(0)->change();
            $table->decimal('ewt', 15, 2)->default(0)->change();
            $table->decimal('subtotal_sales', 15, 2)->default(0)->change();
            $table->decimal('total_lewt', 15, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->change();
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('ptd', 10, 2)->change();
            $table->decimal('balance', 10, 2)->change();
            $table->decimal('subtotal', 10, 2)->change();
            $table->decimal('total', 10, 2)->change();
            $table->decimal('ptd', 10, 2)->change();
            $table->decimal('vatable', 10, 2)->change();
            $table->decimal('vatz', 10, 2)->change();
            $table->decimal('vatx', 10, 2)->change();
            $table->decimal('vat', 10, 2)->change();
            $table->decimal('exvat', 10, 2)->change();
            $table->decimal('ewt', 10, 2)->change();
            $table->decimal('subtotal_sales', 10, 2)->change();
            $table->decimal('total_lewt', 10, 2)->change();
        });
    }
};
