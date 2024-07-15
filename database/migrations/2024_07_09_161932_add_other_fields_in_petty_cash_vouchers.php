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
            if (!Schema::hasColumn('petty_cash_vouchers', 'released_payment_by')) {
                $table->unsignedBigInteger('released_payment_by')->nullable(); // custodian
            }
            if (!Schema::hasColumn('petty_cash_vouchers', 'approved_payment_by')) {
                $table->unsignedBigInteger('approved_payment_by')->nullable(); // approver
            }
            if (!Schema::hasColumn('petty_cash_vouchers', 'received_payment_by')) {
                $table->unsignedBigInteger('received_payment_by')->nullable(); // approver
            }
            if (!Schema::hasColumn('petty_cash_vouchers', 'payment_releaser')) {
                $table->string('payment_releaser')->nullable(); // if released_payment_by null
            }
            if (!Schema::hasColumn('petty_cash_vouchers', 'payment_approver')) {
                $table->string('payment_approver')->nullable(); // if approved_payment_by null
            }
            if (!Schema::hasColumn('petty_cash_vouchers', 'payment_receiver')) {
                $table->string('payment_receiver')->nullable(); // if received_payment_by null
            }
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
