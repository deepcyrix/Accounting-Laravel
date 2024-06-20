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
        Schema::table('conversion_rates', function (Blueprint $table) {
            $table->unsignedBigInteger('base_currency_id')->default(111); //PHP
            $table->unsignedBigInteger('target_currency_id')->default(147); //USD
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('conversion_rates', function (Blueprint $table) {
            $table->dropColumn('base_currency_id');
            $table->dropColumn('target_currency_id');
        });
    }
};
