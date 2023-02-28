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
        Schema::create('project_cash_advances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('payment_request_id')->nullable();
            $table
                ->enum('status', [
                    'draft',
                    'submitted',
                    'uploaded',
                    'liquidated',
                    'approved',
                ]);
            $table->unsignedBigInteger('project_id')->nullable();
            $table->decimal('budget_amt', 10, 2)->default(0);
            $table->decimal('actual_amt', 10, 2)->nullable();
            $table->string('purpose')->nullable();
            $table->string('code')->unique();
            $table->unsignedBigInteger('creator_id');
            $table->string('requestor');
            $table->date('request_date')->nullable();
            $table->dateTime('drafted_date')->nullable();
            $table->dateTime('submitted_date')->nullable();
            $table->dateTime('uploaded_date')->nullable();
            $table->dateTime('approved_date')->nullable();
            $table->enum('variance', ['over', 'under'])->nullable();
            $table->decimal('variance_value', 10, 2)->nullable();

            $table->uuid('uuid')->nullable();
            $table->string('attachment')->nullable();

            $table->string('approved_by')->nullable();
            $table->string('released_by')->nullable();
            $table->string('validated_by')->nullable();
            $table->string('liquidated_by')->nullable();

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
        Schema::dropIfExists('project_cash_advances');
    }
};
