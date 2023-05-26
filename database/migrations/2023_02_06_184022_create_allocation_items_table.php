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
        Schema::create('allocation_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('budget_allocation_id');
            $table->string('code')->unique()->index();

            $table->string('ref_no')->nullable();
            $table->string('allocation_item')->nullable();
            $table->decimal('approx_amt', 10, 2)->default(0);
            $table
                ->foreign('budget_allocation_id')
                ->references('id')
                ->on('budget_allocations')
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
        Schema::dropIfExists('allocation_items');
    }
};
