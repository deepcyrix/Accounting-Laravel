<?php

namespace App\Exports\Outflows;

use App\Helpers\CategoryHelper;
use App\Models\Core\Category;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use Override;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PerCashAdvanceTransaction implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;

    public $moduleClass;

    public $status;

    public $has_journal_entry;
    public $selectedApprover;
    public $selectedReviewer;
    public $requirements_satisfied;

    public function __construct($organization_id, $search, $startDate, $endDate, $moduleClass, $status = null, $has_journal_entry, $selectedApprover, $selectedReviewer, $requirements_satisfied = null)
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
        $this->requirements_satisfied = $requirements_satisfied;
    }

    public function title(): string
    {
        return 'Cash Advance Transactions';
    }

    public function view(): View
    {
        $listedStatus = listStatuses('cash-advances', null);
        $selectedApprover = $this->selectedApprover;
        $selectedReviewer = $this->selectedReviewer;

        $advances = $this->moduleClass::query()
            ->where('organization_id', $this->organization_id)
            ->when($this->requirements_satisfied === 'true', function ($query) {
                $query->requirementsSatisfied();
            })
            ->when($this->requirements_satisfied === 'false', function ($query) {
                $query->requirementsNotSatisfied();
            })
            ->statusSort($this->status, $listedStatus)
            ->journalEntryFilter($this->has_journal_entry, 'budget_amt')
            ->when($this->selectedApprover, function ($query) use($selectedApprover) {
                $user = User::findOrFail($selectedApprover);
                $query->assignedToUser($user, 'approver');
            })
            ->when($selectedReviewer, function ($query) use($selectedReviewer) {
                $user = User::findOrFail($selectedReviewer);
                $query->assignedToUser($user, 'reviewer');
            })
            ->search($this->search)
            ->with('liquidations')
            ->latest();
        if ($this->startDate && $this->endDate) {
            $advances = $advances->whereBetween('request_date', [$this->startDate, $this->endDate]);
        }

        $startDate = $this->startDate;
        $endDate = $this->endDate;
        $rows = collect();
        $advances->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });
        $project = false;
        if ($this->moduleClass == "App\Models\Outflows\ProjectCashAdvance") {
            $project = true;
        }

        // Process category hierarchies
        $categoryHelper = new CategoryHelper();
        $parentColumns = $categoryHelper->getParentCategoryColumns($this->organization_id);
        $processedRows = $categoryHelper->mapEntryCategories($rows, $parentColumns);
        $maxCategoryDepth = $categoryHelper->getMaxCategoryDepth($rows);

        return view('exports.outflows.advances', [
            'rows' => $processedRows,
            'project' => $project,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'parentColumns' => $parentColumns,
            'maxCategoryDepth' => $maxCategoryDepth
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // CA Budget Amount Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // CA Actual Amount Column e.g 12,000.00
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Variance Value Column e.g 12,000.00
            'T' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Budget Amount Column e.g 12,000.00
            'U' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Actual Amount Column e.g 12,000.00
            'W' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Input Tax Column e.g 12,000.00
        ];
    }

}
