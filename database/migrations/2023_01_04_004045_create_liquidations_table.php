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
        Schema::create('liquidations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('cash_advance_id');
            $table->string('code')->unique()->index();
            $table->string('supplier')->nullable();
            $table->date('date')->nullable();
            $table->decimal('budget_amt', 15, 2)->default(0);
            $table->decimal('actual_amt', 15, 2)->nullable();

            $table->string('ref_no')->nullable();
            $table->string('budget_item');
            $table->enum('variance', ['over', 'under'])->nullable();
            $table->decimal('variance_value', 15, 2)->nullable();
            $table->string('purpose')->nullable();

            $table->enum('input_tax_type', ['cgne', 'cge', 'dpg', 'ig', 'dps', 'srn', 'oth'])->nullable();
            $table->decimal('input_tax', 15, 2)->default(0);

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
