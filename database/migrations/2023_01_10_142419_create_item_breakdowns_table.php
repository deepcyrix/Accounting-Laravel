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
        Schema::create('item_breakdowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_item_id')
                ->constrained('invoice_items')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->string('description');
            $table->string('qty');
            $table->softDeletes();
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
        Schema::dropIfExists('item_breakdowns');
    }
};
