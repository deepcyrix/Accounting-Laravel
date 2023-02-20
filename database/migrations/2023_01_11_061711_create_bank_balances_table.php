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
        Schema::create('bank_balances', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->foreignId('bank_account_id')
                    ->constrained('bank_accounts')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            $table->date('date');
            $table->double('balance');
            $table->enum('status', [
                'running',
                'confirmed'
            ])->default('running');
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
        Schema::dropIfExists('bank_balances');
    }
};
