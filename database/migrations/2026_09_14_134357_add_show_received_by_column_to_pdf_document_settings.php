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
        Schema::table('pdf_document_settings', function (Blueprint $table) {
            $table->boolean('show_received_by')->default(true)->after('show_approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pdf_document_settings', function (Blueprint $table) {
            $table->dropColumn('show_received_by');
        });
    }
};
