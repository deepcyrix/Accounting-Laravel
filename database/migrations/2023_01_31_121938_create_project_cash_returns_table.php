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
        Schema::create('project_cash_returns', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique()->index();

            $table->unsignedBigInteger('project_cash_advance_id');
            $table->decimal('cash_returned', 15, 2)->default(0);
            $table->string('received_by');
            $table->dateTime('returned_date');
            $table->enum('variance', ['over', 'under'])->nullable();
            $table->decimal('variance_value', 15, 2)->default(0);
            $table
                ->foreign('project_cash_advance_id')
                ->references('id')
                ->on('project_cash_advances')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('project_cash_returns');
    }
};
