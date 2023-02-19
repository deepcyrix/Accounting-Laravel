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
        Schema::create('bank_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('code')->unique()->index();
            $table->date('date');
            $table->string('desc');
            $table->double('withdrawal')->nullable();
            $table->double('deposit')->nullable();
            $table->double('vat_input')->nullable();
            $table->double('vat_output')->nullable();
            $table->string('reference')->nullable();
            $table->string('remarks')->nullable();
            $table->double('balance');
            $table->string('source_doc')->nullable();
            $table->foreignId('bank_account_id')->constrained('bank_accounts')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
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
        Schema::dropIfExists('bank_transactions');
    }
};
