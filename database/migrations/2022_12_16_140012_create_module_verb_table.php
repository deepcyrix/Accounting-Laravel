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
        if (! Schema::connection('mysql2')->hasTable('module_verb')) {
            Schema::connection('mysql2')->create('module_verb', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('module_id');
                $table->unsignedBigInteger('verb_id');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('module_verb');
    }
};
