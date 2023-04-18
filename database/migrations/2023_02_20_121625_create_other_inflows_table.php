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
        Schema::create('other_inflows', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->foreignId('customer_id')
                ->constrained('customers');
            $table->string('code')->unique()->index();
            $table->string('description');
            $table->decimal('expected_amt', 10, 2)->default(0);
            $table->decimal('actual_amt', 10, 2)->nullable();

            $table->enum('status', [
                'active', 'received',
            ]); //received: Actual Received amount in banks, then notes and then attachment
            $table->date('expected_date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('frequency', [
                'onetime', 'daily', 'weekly', 'monthly', 'quarterly', 'yearly',
            ])->default('onetime');

            $table->dateTime('received_date')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('project_id');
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
        Schema::dropIfExists('other_inflows');
    }
};
