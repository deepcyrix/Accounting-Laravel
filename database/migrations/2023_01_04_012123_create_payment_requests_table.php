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
        Schema::create('payment_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->string('code', 15)->unique();
            $table->string('requestor')->nullable();
            $table->enum('type', ['ca', 'pca', 're', 'ip']);
            $table->enum('mop', ['chv', 'wt', 'cav', 'pcv']);
            $table->string('purpose', 80)->nullable();
            $table->date('request_date');
            $table->date('req_payment_date')->nullable();
            $table->string('payee');
            $table->decimal('total_amt', 10, 2)->default(0);
            $table->unsignedBigInteger('project_id')->nullable();
            $table->text('instructions')->nullable();
            $table->enum(
                'status',
                ['draft', 'submitted', 'uploaded', 'released', 'approved']
            );
            $table->unsignedBigInteger('creator_id');
            $table->dateTime('drafted_date')->nullable();
            $table->dateTime('submitted_date')->nullable();
            $table->dateTime('uploaded_date')->nullable();
            $table->dateTime('released_date')->nullable();
            $table->dateTime('approved_date')->nullable();
            $table->text('review_notes')->nullable();

            $table->string('approved_by')->nullable();
            $table->string('validated_by')->nullable();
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
