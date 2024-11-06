<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project_budget_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('project_cash_advance_id');
            $table->string('code')->unique()->index();
            $table->string('supplier')->nullable();
            $table->date('date')->nullable();
            $table->decimal('budget_amt', 20, 2)->default(0);
            $table->decimal('actual_amt', 20, 2)->nullable();

            $table->string('ref_no')->nullable();
            $table->string('budget_item');
            $table->enum('variance', ['over', 'under'])->nullable();
            $table->decimal('variance_value', 20, 2)->nullable();
            $table->string('purpose')->nullable();

            $table->enum('input_tax_type', ['cgne', 'cge', 'dpg', 'ig', 'dps', 'srn', 'oth'])->nullable();
            $table->decimal('input_tax', 20, 2)->default(0);

            $table
                ->foreign('project_cash_advance_id')
                ->references('id')
                ->on('project_cash_advances')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_budget_items');
    }
};
