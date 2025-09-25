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
            $table->unsignedBigInteger('bank_id')->nullable()->change();
            $table->string('check_num', 25)->nullable()->change();
            // $table->date('check_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->unsignedBigInteger('bank_id')->change();
            $table->string('check_num', 25)->change();
        });
    }
};
