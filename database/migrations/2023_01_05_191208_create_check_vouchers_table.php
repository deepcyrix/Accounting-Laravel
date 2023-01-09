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
        Schema::create('check_vouchers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_request_id')->nullable();
            $table->unsignedBigInteger('organization_id');
            $table->string('code', 15)->unique();
            $table->date('date');
            $table->string('payee');
            $table->unsignedBigInteger('bank_id');
            $table->string('check_num', 25);
            $table->date('check_date')->nullable();
            $table->double('total_amt');
            $table->double('total_debit')->nullable();
            $table->double('total_credit')->nullable();
            $table->string('receiver')->nullable();
            $table->string('prep')->nullable();
            $table->string('certifier')->nullable();
            
            $table->enum('status', ['draft', 'submitted', 'uploaded', 'approved']);
            $table->unsignedBigInteger('creator_id');
            $table->dateTime('drafted_date')->nullable();
            $table->dateTime('submitted_date')->nullable();
            $table->dateTime('uploaded_date')->nullable();
            $table->dateTime('approved_date')->nullable();
            $table->text('review_notes')->nullable();

            $table->uuid('uuid')->nullable();
            $table->string('attachment')->nullable();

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
        Schema::dropIfExists('check_vouchers');
    }
};
