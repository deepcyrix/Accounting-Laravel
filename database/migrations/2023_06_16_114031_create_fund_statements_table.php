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
        Schema::create('fund_statements', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('ref')->nullable();
            $table->text('description')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('fund_account_id')->constrained('fund_accounts')
                ->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('fund_statements');
    }
};
