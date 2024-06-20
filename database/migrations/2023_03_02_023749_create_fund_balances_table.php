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
        Schema::create('fund_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('code')->unique()->index();
            $table->foreignId('fund_account_id')->constrained()
                ->onDelete('cascade')->onUpdate('cascade');
            $table->date('date');
            $table->decimal('balance', 15, 2)->default(0);
            $table->enum('status', [
                'beginning',
                'running',
                'confirmed',
            ])->default('running');
            $table->string('remarks')->nullable();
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
        Schema::dropIfExists('fund_balances');
    }
};
