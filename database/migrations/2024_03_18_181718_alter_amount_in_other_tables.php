<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->decimal('withdrawal', 20, 2)->nullable()->change();
            $table->decimal('deposit', 20, 2)->nullable()->change();
            $table->decimal('vat_input', 20, 2)->nullable()->change();
            $table->decimal('vat_output', 20, 2)->nullable()->change();
            $table->decimal('balance', 20, 2)->default(0)->change();
        });

        Schema::table('bank_balances', function (Blueprint $table) {
            $table->decimal('balance', 20, 2)->default(0)->change();
        });

        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->decimal('withdrawal', 20, 2)->nullable()->change();
            $table->decimal('deposit', 20, 2)->nullable()->change();
            $table->decimal('vat_input', 20, 2)->nullable()->change();
            $table->decimal('vat_output', 20, 2)->nullable()->change();
            $table->decimal('balance', 20, 2)->default(0)->change();
        });

        Schema::table('fund_balances', function (Blueprint $table) {
            $table->decimal('balance', 20, 2)->default(0)->change();
        });

        Schema::table('conversion_rates', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
        });

        Schema::table('overpayments', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
        });

        Schema::table('arcs', function (Blueprint $table) {
            $table->decimal('amount', 20, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->decimal('withdrawal', 15, 2)->nullable()->change();
            $table->decimal('deposit', 15, 2)->nullable()->change();
            $table->decimal('vat_input', 15, 2)->nullable()->change();
            $table->decimal('vat_output', 15, 2)->nullable()->change();
            $table->decimal('balance', 15, 2)->default(0)->change();
        });

        Schema::table('bank_balances', function (Blueprint $table) {
            $table->decimal('balance', 15, 2)->default(0)->change();
        });

        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->decimal('withdrawal', 15, 2)->nullable()->change();
            $table->decimal('deposit', 15, 2)->nullable()->change();
            $table->decimal('vat_input', 15, 2)->nullable()->change();
            $table->decimal('vat_output', 15, 2)->nullable()->change();
            $table->decimal('balance', 15, 2)->default(0)->change();
        });

        Schema::table('fund_balances', function (Blueprint $table) {
            $table->decimal('balance', 15, 2)->default(0)->change();
        });

        Schema::table('conversion_rates', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('overpayments', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });

        Schema::table('arcs', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });
    }
};
