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
        Schema::create('pdf_document_settings', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index();
            $table->unsignedBigInteger('organization_id');

            $table->string('document_type'); // e.g payment-requests, invoices etc. plural values
            $table->json('category_ids')->nullable(); // IDs of parent categories shown in the PDF
            $table->boolean('show_document_stamp')->default(true); // Whether to show the document stamp in the PDF
            // Document stamp additional settings
            $table->boolean('show_prepared_by')->default(true);
            $table->boolean('show_reviewed_by')->default(true); // Whether to show the reviewed by section in the PDF
            $table->boolean('show_approved_by')->default(true); // Whether to show the approved by section in the PDF

            $table->boolean('show_manual_approver')->default(true); // Whether to show the manual approver in the PDF

            $table->unsignedBigInteger('creator_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdf_document_settings');
    }
};
