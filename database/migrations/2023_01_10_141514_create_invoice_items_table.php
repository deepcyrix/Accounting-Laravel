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
            $table->text('description')->nullable();
            $table->string('unit_cost')->nullable();

            //for service item based
            $table->unsignedBigInteger('service_item_id')->nullable();

            $table->unsignedBigInteger('invoice_period_id')->nullable();
            $table->enum('vat_type', ['VATable', 'VAT Zero_Rated', 'VAT Exempt']);
            $table->text('notes')->nullable();
            $table->decimal('qty', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2)-> nullable();

            $table
                ->foreign('invoice_id')
                ->references('id')
                ->on('invoices')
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
        Schema::dropIfExists('invoice_items');
    }
};
