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
        Schema::table('collection_histories', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->onUpdate('cascade')
                ->nullable()
                ->onDelete('cascade');
            $table->decimal('credit', 15, 2)->default(0);
            $table->dropForeign(['invoice_id']);
            $table->dropColumn('invoice_id');
            // $table->nullableMorphs('collectible');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('collection_histories', function (Blueprint $table) {
            $table->dropColumn('customer_id');
            $table->dropColumn('credit');
        });
    }
};
