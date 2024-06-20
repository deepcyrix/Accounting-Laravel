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
        if (! Schema::connection('mysql2')->hasTable('platforms')) {
            Schema::connection('mysql2')->create('platforms', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('alias')->unique();
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('url');
                $table->string('logo')->nullable();
                $table->uuid('uuid')->nullable();

                $table->index('alias');

                $table->timestamps();
                $table->softDeletes();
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
        Schema::dropIfExists('platforms');
    }
};
