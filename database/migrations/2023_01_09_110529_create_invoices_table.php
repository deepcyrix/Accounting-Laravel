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
            $table->double('exvat')->nullable();

            //incvat
            $table->double('vatable')->nullable();
            $table->double('vatz')->nullable();
            $table->double('vatx')->nullable();
            $table->double('wth')->nullable();

            //progress billing
            $table->double('ptd')->nullable();
            $table->double('balance')->nullable(); //totaldue

            //common
            $table->double('vat')->nullable();
            $table->double('subtotal');
            $table->double('total');

            $table->enum('status', [
                    'draft', 'submitted', 'approved', 'sent', 'cancelled', ]);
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
