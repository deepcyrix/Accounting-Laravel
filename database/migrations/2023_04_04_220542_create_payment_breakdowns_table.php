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
            $table->decimal('cgne', 15, 2)->default(0); //vat sales
            $table->decimal('cge', 15, 2)->default(0);
            $table->decimal('dpg', 15, 2)->default(0);
            $table->decimal('ig', 15, 2)->default(0);
            $table->decimal('dps', 15, 2)->default(0);
            $table->decimal('srn', 15, 2)->default(0);
            $table->decimal('oth', 15, 2)->default(0);
            $table->decimal('total_purchases', 15, 2)->default(0);
            $table->decimal('cgne_it', 15, 2)->default(0); //vat sales
            $table->decimal('cge_it', 15, 2)->default(0);
            $table->decimal('dpg_it', 15, 2)->default(0);
            $table->decimal('ig_it', 15, 2)->default(0);
            $table->decimal('dps_it', 15, 2)->default(0);
            $table->decimal('srn_it', 15, 2)->default(0);
            $table->decimal('oth_it', 15, 2)->default(0);
            $table->decimal('total_taxes', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->decimal('ewt_amt', 15, 2)->default(0);
            $table->enum('ewt_status', ['pending', 'received']);
            $table->decimal('total_lewt_amt', 15, 2)->default(0);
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
