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
        Schema::create('liquidations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('cash_advance_id');
            $table->string('code')->unique()->nullable();
            $table->string('supplier')->nullable();
            $table->date('date')->nullable();
            $table->double('budget_amt');
            $table->double('actual_amt')->nullable();
            $table->uuid('uuid')->nullable();
            $table->string('attachment')->nullable();
            $table->string('ref_no')->nullable();
            $table->string('budget_item');
            $table->enum('variance', ['over', 'under'])->nullable();
            $table->double('variance_value')->nullable();
            $table->string('purpose')->nullable();

            $table
                ->foreign('cash_advance_id')
                ->references('id')
                ->on('cash_advances')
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
        Schema::dropIfExists('liquidations');
    }
};
