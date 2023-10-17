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
            $table->decimal('exvat', 15, 2)->default(0);

            //incvat
            $table->decimal('vatable', 15, 2)->default(0);
            $table->decimal('vatz', 15, 2)->default(0);
            $table->decimal('vatx', 15, 2)->default(0);

            //progress billing
            $table->decimal('ptd', 15, 2)->default(0);
            $table->decimal('balance', 15, 2)->default(0); //totaldue

            //common
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('ewt', 15, 2)->default(0);
            $table->decimal('subtotal_sales', 15, 2)->default(0);
            $table->decimal('total_lewt', 15, 2)->default(0);

            $table->enum('category', ['sales', 'service', 'progress-billing']);
            $table->enum('collection_status', [
                'unpaid', 'paid', 'partial',
            ])->default('unpaid');

            $table->text('public_notes')->nullable();
            $table->text('private_notes')->nullable();
            $table->string('remarks')->nullable();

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
