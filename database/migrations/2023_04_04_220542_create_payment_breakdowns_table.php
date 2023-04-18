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
        Schema::create('payment_breakdowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_request_id')
                ->constrained('payment_requests');
            $table->decimal('vatable', 10, 2)->default(0); //vat sales
            $table->decimal('vatz', 10, 2)->default(0);
            $table->decimal('vatx', 10, 2)->default(0);
            $table->decimal('subtotal_purchases', 10, 2)->default(0);

            $table->decimal('vat', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('nqv', 10, 2)->default(0);

            $table->decimal('ewt', 10, 2)->default(0);
            $table->enum('ewt_status', ['pending', 'received']);
            $table->decimal('total_lewt', 10, 2)->default(0);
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
        Schema::dropIfExists('payment_breakdowns');
    }
};
