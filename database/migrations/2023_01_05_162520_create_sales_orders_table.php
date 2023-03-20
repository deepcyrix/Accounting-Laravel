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
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->string('code')->unique();
            $table->date('date');
            $table->decimal('amount', 10, 2)->default(0);
            // $table->unsignedBigInteger('inflow_status_id');
            $table->unsignedBigInteger('customer_id');
            $table->dateTime('uploaded_date')->nullable();
            $table->uuid('uuid')->nullable();
            $table->string('attachment')->nullable();

            $table->enum('category', ['sales', 'services']);
            $table->unsignedBigInteger('creator_id');

            $table->index('code');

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
        Schema::dropIfExists('sales_orders');
    }
};
