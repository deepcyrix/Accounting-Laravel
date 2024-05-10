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
        Schema::table('contract_files', function (Blueprint $table) {
            $table->dropForeign(['project_id']);

            $table->foreignId('project_id')
                ->nullable()
                ->change()
                ->constrained('projects')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->unsignedBigInteger('project_id')->nullable()->change();
        });

        Schema::table('project_collections', function (Blueprint $table) {
            $table->dropForeign(['project_id']);

            $table->foreignId('project_id')
                ->nullable()
                ->change()
                ->constrained('projects')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->nullable()->change();
        });

        Schema::table('other_inflows', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->nullable()->change();
        });

        Schema::table('arcs', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_files', function (Blueprint $table) {
            $table->dropForeign(['project_id']);

            $table->foreignId('project_id')
                ->change()
                ->constrained('projects')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::table('project_collections', function (Blueprint $table) {
            $table->dropForeign(['project_id']);

            $table->foreignId('project_id')
                ->change()
                ->constrained('projects')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->change();
        });

        Schema::table('other_inflows', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->change();
        });

        Schema::table('arcs', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->change();
        });
    }
};
