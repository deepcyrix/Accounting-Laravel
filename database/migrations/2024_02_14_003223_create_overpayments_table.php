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
        Schema::create('overpayments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('invoice_id');
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('status')->default('unapplied');
            $table->text('remarks')->nullable();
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
        Schema::dropIfExists('overpayments');
    }
};
