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

    public function isShowSettings(string $stampType): bool
    {
        $setting = $this->pdfDocumentSetting();

        if (!$setting || !$setting->show_document_stamp) {
            return true; // Default show stamps
        }

        $settingField = match ($stampType) {
            'preparer' => 'show_prepared_by',
            'reviewer', 'reviewed_by' => 'show_reviewed_by',
            'approver' => 'show_approved_by',
            'receiver' => 'show_received_by',
            default => null,
        };

        return $settingField !== null && (bool) $setting->{$settingField};
    }
}
