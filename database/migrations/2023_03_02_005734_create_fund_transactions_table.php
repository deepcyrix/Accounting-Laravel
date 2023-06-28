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
        Schema::create('fund_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('code')->unique()->index();
            $table->date('date');
            $table->string('desc');
            $table->decimal('withdrawal', 10, 2)->nullable();
            $table->decimal('deposit', 10, 2)->nullable();
            $table->decimal('vat_input', 10, 2)->nullable();
            $table->decimal('vat_output', 10, 2)->nullable();
            $table->decimal('balance', 10, 2)->default(0);
            $table->string('reference')->nullable();
            $table->string('remarks')->nullable();
            $table->string('source_doc')->nullable();
            $table->unsignedBigInteger('creator_id');
            $table->foreignId('fund_account_id')->constrained()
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
        Schema::dropIfExists('fund_transactions');
    }
};
