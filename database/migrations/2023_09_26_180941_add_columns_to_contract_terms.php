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
        Schema::table('contract_terms', function (Blueprint $table) {
            $table->unsignedBigInteger('amount')->default(0);
            $table->string('percentage');
            $table->text('description')->nullable()->change();
            $table->text('demands')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_terms', function (Blueprint $table) {
            $table->dropColumn('amount');
            $table->dropColumn('percentage');
            $table->dropColumn('description');
            $table->dropColumn('demands');
        });
    }
};
