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
        Schema::table('acknowledgement_receipts', function (Blueprint $table) {
            $table->string('receiver')->nullable()->change();
            $table->dateTime('received_date')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('acknowledgement_receipts', function (Blueprint $table) {
            $table->string('receiver')->nullable(false)->change();
            $table->dateTime('received_date')->nullable(false)->change();
        });
    }
};
