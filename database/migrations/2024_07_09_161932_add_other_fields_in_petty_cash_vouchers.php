<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->unsignedBigInteger('released_payment_by')->nullable(); //custodian
            $table->unsignedBigInteger('approved_payment_by')->nullable(); //approver
            $table->unsignedBigInteger('received_payment_by')->nullable(); //approver
            $table->string('payment_releaser')->nullable(); //if released_payment_by null
            $table->string('payment_approver')->nullable(); //if approved_payment_by null
            $table->string('payment_receiver')->nullable(); //if received_payment_by null
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('released_payment_by');
            $table->dropColumn('approved_payment_by');
            $table->dropColumn('received_payment_by');
            $table->dropColumn('payment_releaser');
            $table->dropColumn('payment_approver');
            $table->dropColumn('payment_receiver');
        });
    }
};
