<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('other_inflow_periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->foreignId('customer_id')
                ->constrained('customers');
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('creator_id');

            $table->string('code')->unique()->index();
            $table->string('description');

            $table->decimal('grand_total', 20, 2)->default(0);

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('period', [
                'onetime', 'daily', 'weekly', 'monthly', 'quarterly', 'yearly',
            ])->default('onetime');
            $table->enum('weekday', [
                'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'
            ])->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('other_inflow_periods');
    }
};
