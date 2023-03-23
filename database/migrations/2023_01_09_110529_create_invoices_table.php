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
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('sales_order_id')->nullable();
            $table->string('code')->unique();

            $table->date('inv_date');
            $table->date('due_date');

            //exvat
            $table->string('reference')->nullable();
            $table->decimal('exvat', 10, 2)->nullable();

            //incvat
            $table->decimal('vatable', 10, 2)->nullable();
            $table->decimal('vatz', 10, 2)->nullable();
            $table->decimal('vatx', 10, 2)->nullable();
            $table->decimal('wth', 10, 2)->nullable();

            //progress billing
            $table->decimal('ptd', 10, 2)->nullable();
            $table->decimal('balance', 10, 2)->nullable(); //totaldue

            //common
            $table->decimal('vat', 10, 2)->nullable();
            $table->decimal('subtotal', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();

            $table->enum('status', [
                'draft', 'submitted', 'approved', 'sent', 'cancelled'
            ]);
            $table->enum('collection_status', [
                'unpaid', 'paid', 'partial'
            ])->default('unpaid');

            $table->enum('type', ['ExVAT', 'IncVAT']);
            $table->text('public_notes')->nullable();
            $table->text('private_notes')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->dateTime('drafted_date')->nullable();
            $table->dateTime('submitted_date')->nullable();
            $table->unsignedBigInteger('approver_id')->nullable();
            $table->dateTime('approved_date')->nullable();

            $table->dateTime('uploaded_date')->nullable();
            $table->uuid('uuid')->nullable();
            $table->string('attachment')->nullable();

            $table->enum('category', ['sales', 'service', 'progress-billing']);
            $table->unsignedBigInteger('creator_id');
            $table->index('code');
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
