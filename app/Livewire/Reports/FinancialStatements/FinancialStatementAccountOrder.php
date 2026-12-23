<?php

namespace App\Livewire\Reports\FinancialStatements;

use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

abstract class FinancialStatementAccountOrder extends Component
{
    #[Locked]
    public int $coaLevel;

    #[Locked]
    public string $reportUrl;

    #[Locked]
    public array $accountOptionsBySection = [];

    #[Locked]
    public array $savedOrderBySection = [];

    #[Locked]
    public array $stagedOrderBySection = [];

    public function mount(
        int $coaLevel,
        array $accountOptions,
        array $accountOrder,
        string $reportUrl
    ): void {
        $this->coaLevel = $coaLevel;
        $this->reportUrl = $reportUrl;

        foreach (collect($accountOptions)->groupBy('section') as $section => $options) {
            $sectionOptions = $options->keyBy('id')->all();
            $sectionAccountIds = array_map('intval', array_keys($sectionOptions));
            $preferredOrder = collect($accountOrder)
                ->map(fn ($accountId) => (int) $accountId)
                ->filter(fn (int $accountId) => \in_array($accountId, $sectionAccountIds, true))
                ->unique()
                ->values()
                ->all();

            $this->accountOptionsBySection[$section] = $sectionOptions;
            $this->savedOrderBySection[$section] = array_merge(
                $preferredOrder,
                array_values(array_diff($sectionAccountIds, $preferredOrder))
            );
        }

        $this->stagedOrderBySection = $this->savedOrderBySection;
    }

    public function moveAccount(
        string $section,
        int $draggedAccountId,
        int $targetAccountId,
        bool $placeAfter = false
    ): void {
        if (! \array_key_exists($section, $this->stagedOrderBySection)) {
            throw ValidationException::withMessages([
                'stagedOrderBySection' => 'The selected statement section is not available.',
            ]);
        }

        $sectionOrder = $this->stagedOrderBySection[$section];
        $draggedIndex = array_search($draggedAccountId, $sectionOrder, true);
        $targetIndex = array_search($targetAccountId, $sectionOrder, true);

        if ($draggedIndex === false || $targetIndex === false) {
            throw ValidationException::withMessages([
                'stagedOrderBySection' => 'Choose accounts from the same statement section.',
            ]);
        }

        if ($draggedIndex === $targetIndex) {
            return;
        }

        array_splice($sectionOrder, $draggedIndex, 1);
        $targetIndex = array_search($targetAccountId, $sectionOrder, true);
        array_splice($sectionOrder, $targetIndex + (int) $placeAfter, 0, [$draggedAccountId]);

        $this->stagedOrderBySection[$section] = array_values($sectionOrder);
    }

    public function discardChanges(): void
    {
        $this->stagedOrderBySection = $this->savedOrderBySection;
    }

    public function save(): void
    {
        $organizationId = auser()->organization->id;
        $availableOptions = $this->accountOrderOptions($organizationId, $this->coaLevel);
        $availableBySection = collect($availableOptions)
            ->groupBy('section')
            ->map(fn ($options) => array_map('intval', $options->pluck('id')->all()))
            ->all();
        $stagedSections = array_keys(array_filter(
            $this->stagedOrderBySection,
            fn (array $accountIds) => $accountIds !== []
        ));
        $availableSections = array_keys($availableBySection);
        sort($stagedSections);
        sort($availableSections);

        if ($stagedSections !== $availableSections) {
            throw ValidationException::withMessages([
                'stagedOrderBySection' => 'The staged account order no longer matches the available COA.',
            ]);
        }

        $accountOrder = [];

        foreach ($availableBySection as $section => $availableIds) {
            $sectionOrder = array_map(
                'intval',
                $this->stagedOrderBySection[$section] ?? []
            );
            $sortedSectionOrder = $sectionOrder;
            sort($sortedSectionOrder);
            sort($availableIds);

            if ($sortedSectionOrder !== $availableIds) {
                throw ValidationException::withMessages([
                    'stagedOrderBySection' => 'Each available account must appear exactly once in its section.',
                ]);
            }

            array_push($accountOrder, ...$sectionOrder);
        }

        $settingModel = $this->settingModelClass();
        $setting = $settingModel::firstOrNew([
            'organization_id' => $organizationId,
        ]);
        $accountOrders = $setting->account_orders ?? [];
        $accountOrders[(string) $this->coaLevel] = $accountOrder;
        $setting->account_orders = $accountOrders;
        $setting->save();

        session()->flash('info', 'The '.$this->statementLabel().' account order has been saved for this organization.');
        $this->redirect($this->reportUrl);
    }

    public function render()
    {
        return view('livewire.reports.financial-statements.financial-statement-account-order', [
            'hasUnsavedChanges' => $this->stagedOrderBySection !== $this->savedOrderBySection,
        ]);
    }

    abstract protected function accountOrderOptions(int $organizationId, int $coaLevel): array;

    abstract protected function settingModelClass(): string;

    abstract protected function statementLabel(): string;
}
