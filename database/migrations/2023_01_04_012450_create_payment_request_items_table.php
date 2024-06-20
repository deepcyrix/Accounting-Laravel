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
        Schema::create('payment_request_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('organization_id');
            $table->string('code')->unique()->nullable();
            $table->string('name', 80);
            $table->decimal('amt', 15, 2)->default(0);
            $table->string('purpose')->nullable();

            $table->enum('input_tax_type', ['cgne', 'cge', 'dpg', 'ig', 'dps', 'srn', 'oth'])->nullable();
            $table->decimal('input_tax', 15, 2)->default(0);

            $table
                ->foreignId('payment_request_id')
                ->contrained('payment_requests');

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
        Schema::dropIfExists('payment_request_items');
    }
};
