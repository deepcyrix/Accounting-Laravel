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
        Schema::create('service_item_breakdowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_item_id')
                ->constrained('service_items')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->string('description');
            $table->string('qty');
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
        Schema::dropIfExists('service_item_breakdowns');
    }
};
