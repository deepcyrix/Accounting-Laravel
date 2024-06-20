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
        if (! Schema::connection('mysql2')->hasTable('organizations')) {
            Schema::connection('mysql2')->create('organizations', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('code')->unique();
                $table->string('name')->index();
                $table->uuid('uuid')->nullable();
                $table->string('logo')->nullable();
                $table->uuid('icon_uuid')->nullable();
                $table->string('icon_logo')->nullable();
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->enum('type', [
                    'local', 'foreign', 'deep',
                ]);
                $table->enum('status', [
                    'onboarding', 'active', 'inactive', 'archived',
                ]);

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
        Schema::dropIfExists('organizations');
    }
};
