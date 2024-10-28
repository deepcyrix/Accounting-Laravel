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
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->string('recon_status')->default('unreconciled');
            $table->string('data_source')->default('manual');
            $table->decimal('conversion_rate', '20','2')->nullable();
            $table->foreignId('bank_recon_id')
                ->nullable()
                ->constrained()
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('bank_transactions', 'recon_status')) {
                $table->dropColumn('recon_status');
            }
            
            if (Schema::hasColumn('bank_transactions', 'data_source')) {
                // $table->dropColumn('data_source');
            }
            
            if (Schema::hasColumn('bank_transactions', 'conversion_rate')) {
                $table->dropColumn('conversion_rate');
            }
            
            if (Schema::hasColumn('bank_transactions', 'bank_recon_id')) {
                // $table->dropForeign(['bank_recon_id']);
            }
            if (Schema::hasColumn('bank_transactions', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
