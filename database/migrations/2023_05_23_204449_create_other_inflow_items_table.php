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
        Schema::create('other_inflow_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('other_inflow_id');
            $table->string('code')->unique()->index();

            $table->string('ref_no')->nullable();
            $table->string('inflow_item');
            $table->decimal('expected_amt', 10, 2)->default(0);

            $table->text('notes')->nullable();

            $table
                ->foreign('other_inflow_id')
                ->references('id')
                ->on('other_inflows')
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
        Schema::dropIfExists('other_inflow_items');
    }
};
