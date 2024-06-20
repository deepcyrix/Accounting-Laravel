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
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('bank_id');
            $table->string('account_number');
            $table->string('routing_number')->nullable();
            $table->unsignedBigInteger('account_type_id');
            $table->unsignedBigInteger('currency_id');
            $table->string('currency_code')->nullable();
            $table->string('label')->nullable();
            $table->unsignedBigInteger('creator_id');
            // $table->boolean('is_active')->default(1);
            $table->enum('status', ['active', 'inactive', 'closed'])
                ->default('active');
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
        Schema::dropIfExists('bank_accounts');
    }
};
