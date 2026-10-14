<?php

namespace App\Concerns;

use App\Models\Core\Settings\PdfDocumentSetting;

trait PdfDocumentSettingTrait
{
    /**
     * Get the approval policy for this document
     * Requires the model to have 'document_type' and 'organization_id' attributes
     */
    public function pdfDocumentSetting()
    {
        // Get the organization ID (from model or current user's organization)
        $organizationId = $this->organization_id ?? auser()->organization->id;

        // Get the document type from the model
        $documentType = $this->document_type;

        // If document type is not available, return null
        if (!$documentType) {
            return null;
        }

        return PdfDocumentSetting::where('organization_id', $organizationId)
            ->where('document_type', $documentType)
            ->first();
    }

    public function isCategorySettings(): bool
    {
        return !empty($this->pdfDocumentSetting()?->category_ids);
    }

    public function shouldHideDocumentId(): bool
    {
        return (bool) $this->pdfDocumentSetting()?->hide_document_id;
    }
}
