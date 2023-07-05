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
        Schema::create('acknowledgement_receipts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->unsignedBigInteger('organization_id');
            $table->string('received_from');
            $table->decimal('amount', 10, 2)->default(0);
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->string('branch')->nullable();
            $table->string('reference')->nullable();
            $table->text('terms')->nullable();
            $table->text('purpose')->nullable();;
            $table->string('receiver');
            $table->string('receiver_position')->nullable();
            $table->date('received_date');
            $table->unsignedBigInteger('creator_id');

            $table->dateTime('uploaded_date')->nullable();
            $table->uuid('uuid')->nullable();
            $table->string('attachment')->nullable();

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
        Schema::dropIfExists('acknowledgement_receipts');
    }
};
