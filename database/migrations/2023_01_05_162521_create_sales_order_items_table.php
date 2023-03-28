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
        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('sales_order_id');
            $table->string('item');
            $table->text('description')->nullable();
            $table->decimal('qty', 10, 2)->default(0);
            $table->string('unit_type')->nullable();
            $table->decimal('unit_cost', 10, 2)-> nullable();
            $table->decimal('amount', 10, 2)-> nullable();

             $table
                ->foreignId('sales_order_id')
                ->references('id')
                ->on('sales_orders')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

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
        Schema::dropIfExists('sales_order_items');
    }
};
