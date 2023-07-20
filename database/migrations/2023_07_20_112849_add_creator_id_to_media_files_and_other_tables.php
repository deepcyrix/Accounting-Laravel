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
        Schema::table('media_files', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id');
        });

        Schema::table('acknowledgement_receipts', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id');
        });

        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id');
        });

        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id');
        });

        Schema::table('custodians', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id');
        });

        Schema::table('fund_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id');
        });

        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('media_files', function (Blueprint $table) {
            $table->dropIfExists('creator_id');
        });

        Schema::table('acknowledgement_receipts', function (Blueprint $table) {
            $table->dropIfExists('creator_id');
        });

        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->dropIfExists('creator_id');
        });

        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->dropIfExists('creator_id');
        });

        Schema::table('custodians', function (Blueprint $table) {
            $table->dropIfExists('creator_id');
        });

        Schema::table('fund_accounts', function (Blueprint $table) {
            $table->dropIfExists('creator_id');
        });

        Schema::table('fund_transactions', function (Blueprint $table) {
            $table->dropIfExists('creator_id');
        });
    }
};
