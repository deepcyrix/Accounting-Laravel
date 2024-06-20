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
        Schema::create('order_item_breakdowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_item_id')
                ->constrained('sales_order_items')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->string('description');
            $table->string('qty');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_item_breakdowns');
    }
};
