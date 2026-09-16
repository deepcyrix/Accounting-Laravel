<?php

namespace App\Livewire\Core\Settings\PdfDocumentSetting;

use App\Models\Core\Category;
use App\Models\Core\Settings\PdfDocumentSetting;
use Livewire\Component;

class TabContent extends Component
{
    public string $documentType;

    public array $categoryIds = [];
    public bool $showDocumentStamp = true;
    public bool $showPreparedBy = true;
    public bool $showReviewedBy = true;
    public bool $showApprovedBy = true;
    public bool $showReceivedBy = true;
    public bool $showManualApprover = true;

    public function mount(string $documentType): void
    {
        $this->documentType = $documentType;
        $this->loadSettings();
    }

    public function updatedShowDocumentStamp(bool $enabled): void
    {
        if (!$enabled) {
            $this->showPreparedBy = false;
            $this->showReviewedBy = false;
            $this->showApprovedBy = false;
            $this->showReceivedBy = false;
            // $this->showManualApprover = false;
        }
    }

    protected function loadSettings(): void
    {
        $setting = PdfDocumentSetting::query()
            ->forOrganization(auser()->organization->id)
            ->forDocumentType($this->documentType)
            ->first();

        if (!$setting) {
            return;
        }

        $this->categoryIds = $setting->category_ids ?? [];
        $this->showDocumentStamp = $setting->show_document_stamp;
        $this->showPreparedBy = $setting->show_prepared_by;
        $this->showReviewedBy = $setting->show_reviewed_by;
        $this->showApprovedBy = $setting->show_approved_by;
        $this->showReceivedBy = $setting->show_received_by;
        $this->showManualApprover = $setting->show_manual_approver;
    }
    public function render()
    {
        return view('livewire.core.settings.pdf-document-setting.tab-content', [
            'parentCategories' => Category::query()
                ->where('organization_id', auser()->organization->id)
                ->whereNull('parent_id')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
