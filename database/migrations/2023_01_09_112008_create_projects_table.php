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
        Schema::create('projects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->string('code')->unique()->index();
            $table->string('name');
            $table->string('lead')->nullable();
            $table->string('location')->nullable();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status')->default('not-started');
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('exvat', 15, 2)->default(0);
            $table->decimal('vat', 15, 2)->default(0);
            $table->date('contract_date')->nullable();
            $table->date('amended_date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->string('tax_type')->nullable();
            $table->string('sig_client')->nullable();
            $table->string('sig_contractors')->nullable();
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
        Schema::dropIfExists('projects');
    }
};
