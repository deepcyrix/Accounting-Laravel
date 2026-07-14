<?php

namespace App\Exports\Outflows;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CashAdvanceExport implements WithMultipleSheets
{
    use Exportable;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;

    public $moduleClass;

    public $status;

    public $has_journal_entry;
    public $selectedApprover;
    public $selectedReviewer;

    public function __construct($organization_id, $search, $startDate, $endDate, $moduleClass, $status = null, $has_journal_entry, $selectedApprover, $selectedReviewer)
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->moduleClass = $moduleClass;
        $this->status = $status;
        $this->has_journal_entry = $has_journal_entry;
        $this->selectedApprover = $selectedApprover;
        $this->selectedReviewer = $selectedReviewer;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];

        $sheets['Cash Advance Transactions'] = new PerCashAdvanceTransaction(
            $this->organization_id,
            $this->search,
            $this->startDate,
            $this->endDate,
            $this->moduleClass,
            $this->status,
            $this->has_journal_entry,
            $this->selectedApprover,
            $this->selectedReviewer,
        );

        $sheets['Liquidation Breakdowns'] = new PerCashAdvanceLiquidation(
            $this->organization_id,
            $this->search,
            $this->startDate,
            $this->endDate,
            $this->moduleClass,
            $this->status,
            $this->has_journal_entry,
            $this->selectedApprover,
            $this->selectedReviewer,
        );

        return $sheets;
    }
}
