<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimezoneUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::connection('mysql2')->hasTable('timezone_user')) {
            Schema::connection('mysql2')->create('timezone_user', function (Blueprint $table) {
                $table->foreignId('timezone_id')->constrained('timezones')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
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
        Schema::dropIfExists('timezone_user');
    }
}
