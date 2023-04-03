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
        Schema::create('invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique()->index();

            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('sales_order_id')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('tax_code_id')->nullable();
            $table->unsignedBigInteger('creator_id');

            $table->date('inv_date');
            $table->date('due_date');

            //exvat
            $table->string('reference')->nullable();
            $table->decimal('exvat', 10, 2)->default(0);

            //incvat
            $table->decimal('vatable', 10, 2)->default(0);
            $table->decimal('vatz', 10, 2)->default(0);
            $table->decimal('vatx', 10, 2)->default(0);

            //progress billing
            $table->decimal('ptd', 10, 2)->default(0);
            $table->decimal('balance', 10, 2)->default(0); //totaldue

            //common
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('vat', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('ewt', 10, 2)->default(0);
            $table->decimal('subtotal_sales', 10, 2)->default(0);
            $table->decimal('total_lewt', 10, 2)->default(0);

            $table->enum('category', ['sales', 'service', 'progress-billing']);
            $table->enum('collection_status', [
                'unpaid', 'paid', 'partial'
            ])->default('unpaid');

            $table->text('public_notes')->nullable();
            $table->text('private_notes')->nullable();
           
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
        Schema::dropIfExists('invoices');
    }
};
