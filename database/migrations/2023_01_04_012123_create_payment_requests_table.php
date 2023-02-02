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
        Schema::create('payment_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->string('code', 15)->unique();
            $table->string('requestor')->nullable();
            $table->enum('type', ['ca', 'pca', 're', 'ip']);
            $table->enum('mop', ['chv', 'wt', 'cav', 'pcv']);
            $table->string('purpose', 80)->nullable();
            $table->date('request_date');
            $table->date('needed_date')->nullable();
            $table->string('payee');
            $table->double('total_amt')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->text('instructions')->nullable();
            $table->enum('status',
                ['draft', 'submitted', 'uploaded', 'approved']
            );
            $table->unsignedBigInteger('creator_id');
            $table->dateTime('drafted_date')->nullable();
            $table->dateTime('submitted_date')->nullable();
            $table->text('review_notes')->nullable();

            $table->string('approved_by')->nullable();
            $table->string('uploaded_by')->nullable();

            $table->uuid('uuid')->nullable();
            $table->string('wt_attachment')->nullable(); //for wt only
            $table->string('attachment')->nullable(); //uploaded file
            $table->unsignedBigInteger('tax_code_id')->nullable();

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
        Schema::dropIfExists('payment_requests');
    }
};
