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
        Schema::create('signatories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('title');
            $table->string('name');
            $table->string('position')->nullable();
            // $table->unsignedBigInteger('signatoryable_id');
            // $table->string('signatoryable_type');
            // $table->index(['signatoryable_id', 'signatoryable_type']);
            $table->nullableMorphs('signatoryable');
            $table->unsignedSmallInteger('level');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('signatories');
    }
};
