<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Kalnoy\Nestedset\NestedSet;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the Rinvex Tables first
        Schema::dropIfExists('categorizables');
        Schema::dropIfExists('categories');

        
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('code')->unique()->index();
            $table->string('name', 255);
            $table->string('description')->nullable();
            $table->string('color',10)->nullable();

            // $table->unsignedBigInteger('parent_id')->nullable();

            // $table->unsignedInteger('_lft');
            // $table->unsignedInteger('_rgt');

            NestedSet::columns($table);

            $table->timestamps();

            // $table->foreign('parent_id')
            //     ->references('id')
            //     ->on('categories')
            //     ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
