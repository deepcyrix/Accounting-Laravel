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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('invoice_id');
            //for progress billing
            $table->string('item')->nullable();
            $table->string('description')->nullable();
            $table->string('unit_cost')->nullable();

            //for service item based
            $table->unsignedBigInteger('service_item_id')->nullable();

            $table->unsignedBigInteger('invoice_period_id')->nullable();
            $table->text('notes')->nullable();
            $table->double('qty')->nullable();
            $table->double('subtotal')->nullable();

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
        Schema::dropIfExists('invoice_items');
    }
};
