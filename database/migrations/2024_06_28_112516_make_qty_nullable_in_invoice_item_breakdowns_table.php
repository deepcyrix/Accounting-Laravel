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
        Schema::table('item_breakdowns', function (Blueprint $table) {
            $table->string('qty')->nullable()->change();
        });
        Schema::table('order_item_breakdowns', function (Blueprint $table) {
            $table->string('qty')->nullable()->change();
        });
        Schema::table('service_item_breakdowns', function (Blueprint $table) {
            $table->string('qty')->nullable()->change();
        });
        Schema::table('product_item_breakdowns', function (Blueprint $table) {
            $table->string('qty')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_breakdowns', function (Blueprint $table) {
            $table->string('qty')->nullable(false)->change();
        });
        Schema::table('order_item_breakdowns', function (Blueprint $table) {
            $table->string('qty')->nullable(false)->change();
        });
        Schema::table('service_item_breakdowns', function (Blueprint $table) {
            $table->string('qty')->nullable(false)->change();
        });
        Schema::table('product_item_breakdowns', function (Blueprint $table) {
            $table->string('qty')->nullable(false)->change();
        });
    }
};
