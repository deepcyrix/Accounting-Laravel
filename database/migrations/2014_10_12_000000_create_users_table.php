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
        $tableExist = Schema::connection('mysql2')->hasTable('users');
        if (!$tableExist) {
            Schema::connection('mysql2')->create('users', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('active_organization_id')->nullable();
                $table->string('first_name');
                $table->string('middle_name')->nullable();
                $table->string('last_name');
                $table->string('suffix', 5)->nullable();
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_email_update_at')->nullable();
            $table->integer('email_updates_count')->default(0);
                $table->string('password');
                $table->timestamp('password_changed_at')->nullable();
                $table->string('remember_token', 100)->nullable();
                $table->string('avatar')->nullable();
                $table->uuid('uuid')->nullable();
                $table->string('phone')->nullable()->unique();
                $table->date('birthday')->nullable();
                $table->enum('status', ['online', 'offline', 'away', 'busy'])->default('offline');
                $table->string('bio')->nullable();
                $table->timestamp('last_seen')->nullable();
                $table->enum('type', ['deepend', 'clientend']);
                $table->boolean('is_active')->default(1);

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
        //Schema::dropIfExists('users');
    }
};
