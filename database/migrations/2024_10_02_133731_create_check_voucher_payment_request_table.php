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
        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->dropColumn('payment_request_id');
        });
        Schema::create('check_voucher_payment_request', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('check_voucher_id');
            $table->unsignedBigInteger('payment_request_id');
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->unsignedBigInteger('payment_request_id')->nullable(); // Add back the column, making it nullable (optional)
        });
        Schema::dropIfExists('check_voucher_payment_request');
    }
};
