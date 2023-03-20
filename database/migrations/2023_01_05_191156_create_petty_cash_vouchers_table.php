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
        Schema::create('petty_cash_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 15)->unique();
            $table->date('date')->nullable();
            $table->unsignedBigInteger('organization_id');
            $table->decimal('total_amt', 10, 2)->default(0);
            $table
                ->enum('status', ['draft', 'submitted', 'uploaded', 'approved'])
                ->default('draft');
            $table->string('payee');
            $table->string('payor');
            $table->unsignedBigInteger('payment_request_id')->nullable();
            $table->unsignedBigInteger('creator_id');
            $table->dateTime('drafted_date')->nullable();
            $table->dateTime('submitted_date')->nullable();
            $table->dateTime('uploaded_date')->nullable();
            $table->dateTime('approved_date')->nullable();
            $table->text('review_notes')->nullable();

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
        Schema::dropIfExists('petty_cash_vouchers');
    }
};
