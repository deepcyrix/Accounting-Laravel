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
        Schema::create('payment_request_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('payment_request_id');
            $table->string('code')->unique()->nullable();
            // $table->uuid('uuid')->nullable();
            $table->string('name', 80);
            $table->decimal('amt', 10, 2)->default(0);
            // $table->string('attachment')->nullable();
            $table->string('purpose')->nullable();

            $table
                ->foreign('payment_request_id')
                ->references('id')
                ->on('payment_requests')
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
        Schema::dropIfExists('payment_request_items');
    }
};
