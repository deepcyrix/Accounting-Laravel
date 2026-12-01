<?php

namespace App\Livewire\Core\Settings\JournalEntrySetting;

use App\Models\Core\ChartAccount;
use App\Models\Core\Settings\JournalEntrySetting;
use Livewire\Component;

class TabContent extends Component
{
    public string $documentType;

    public ?int $defaultDebitChartOfAccountId = null;

    public ?int $defaultCreditChartOfAccountId = null;

    public function mount(string $documentType): void
    {
        $this->documentType = $documentType;
        $this->loadSettings();
    }

    protected function loadSettings(): void
    {
        $setting = JournalEntrySetting::query()
            ->forOrganization(auser()->organization->id)
            ->forDocumentType($this->documentType)
            ->first();

        if (! $setting) {
            return;
        }

        $this->defaultDebitChartOfAccountId = $setting->default_debit_chart_of_account_id;
        $this->defaultCreditChartOfAccountId = $setting->default_credit_chart_of_account_id;
    }

    public function render()
    {
        $chartAccounts = ChartAccount::defaultOrder()
            ->with('ancestors')
            ->whereIsLeaf()
            ->organizationWide()
            ->get();

        return view('livewire.core.settings.journal-entry-setting.tab-content', [
            'chartAccounts' => $chartAccounts,
        ]);
    }
}
