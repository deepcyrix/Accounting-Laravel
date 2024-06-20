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
        Schema::create('product_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique()->index();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('project_id')->nullable();
            $table->string('name');
            $table->string('category')->nullable();
            $table->decimal('amount', 15, 2)->default(0); //The cost of the product or the hourly rate.
            $table->string('unit')->nullable(); //e.g., Hour, Task, Consultation
            $table->decimal('duration', 8, 2)->nullable(); //The estimated duration of the product
            $table->string('kind'); //'exvat', 'incvat'
            $table->string('vat_type'); //'VATable', 'VAT Exempt', 'VAT Zero_Rated', 'Non-VAT
            $table->string('availability')->nullable(); // e.g., 24/7, Business Hours
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('modified_by')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_items');
    }
};
