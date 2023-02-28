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
        Schema::create('project_reimbursements', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedBigInteger('project_cash_advance_id');
            $table->decimal('cash_reimbursed', 10, 2)->default(0);
            $table->string('reimbursed_by');
            $table->dateTime('reimbursed_date');
            $table->enum('variance', ['over', 'under'])->nullable();
            $table->decimal('variance_value', 10, 2)->nullable();
            $table->index('code');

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
        Schema::dropIfExists('project_reimbursements');
    }
};
