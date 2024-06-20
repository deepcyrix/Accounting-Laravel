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
        Schema::create('budget_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('creator_id');
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('payee_id');

            $table->string('code')->unique()->index();
            $table->string('requestor')->nullable();
            $table->string('purpose')->nullable();
            $table->date('request_date');

            $table->decimal('total_amt', 15, 2)->default(0);

            $table->enum('status', ['draft', 'active', 'processed']);
            $table->date('approx_date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('frequency', [
                'onetime', 'daily', 'weekly', 'monthly', 'quarterly', 'yearly',
            ])->default('onetime');

            $table->dateTime('processed_date')->nullable();
            $table->text('notes')->nullable();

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
        Schema::dropIfExists('budget_allocations');
    }
};
