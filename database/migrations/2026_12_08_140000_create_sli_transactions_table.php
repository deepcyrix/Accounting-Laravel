<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sli_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('code')->unique();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('creator_id');
            $table->char('taxable_month', 7);
            $table->unsignedInteger('sequence_number');
            $table->string('import_entry_number');
            $table->date('assessment_release_date');
            $table->string('registered_name');
            $table->date('importation_date');
            $table->string('country_of_origin');
            $table->decimal('amount_total_landed_cost', 20, 2);
            $table->decimal('amount_dutiable_value', 20, 2);
            $table->decimal('amount_charges_before_release_from_customs', 20, 2)->nullable();
            $table->decimal('amount_taxable_imports', 20, 2);
            $table->decimal('amount_exempt_imports', 20, 2);
            $table->decimal('amount_vat', 20, 2);
            $table->string('or_number');
            $table->date('vat_payment_date');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['organization_id', 'taxable_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sli_transactions');
    }
};
