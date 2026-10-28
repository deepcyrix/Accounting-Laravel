<?php

namespace App\Exports\Outflows;

use App\Helpers\CategoryHelper;
use App\Models\Outflows\CheckVoucher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CheckVoucherExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;
    public $status;
    public $has_journal_entry;
    public $selectedApprover;
    public $selectedReviewer;

    public function __construct($organization_id, $search, $startDate, $endDate, $status = null, $has_journal_entry, $selectedApprover, $selectedReviewer, $recon_status = null)
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
        $this->has_journal_entry = $has_journal_entry;
        $this->selectedApprover = $selectedApprover;
        $this->selectedReviewer = $selectedReviewer;
        $this->recon_status = $recon_status;
    }

    public function view(): View
    {
        $listedStatus = listStatuses('cash-vouchers', null);
        $selectedApprover = $this->selectedApprover;
        $selectedReviewer = $this->selectedReviewer;
        $advances = CheckVoucher::query()
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, $listedStatus)
            ->when($this->selectedApprover, function ($query) use($selectedApprover) {
                $user = User::findOrFail($selectedApprover);
                $query->assignedToUser($user, 'approver');
            })
            ->when($selectedReviewer, function ($query) use($selectedReviewer) {
                $user = User::findOrFail($selectedReviewer);
                $query->assignedToUser($user, 'reviewer');
            })
            ->bankReconStatus($this->recon_status, 'total_amt')
            ->search($this->search)
            ->with('checkItems')
            ->latest();
        if ($this->startDate && $this->endDate) {
            $advances = $advances->whereBetween('date', [$this->startDate, $this->endDate]);
        }
        $startDate = $this->startDate;
        $endDate = $this->endDate;
        $rows = collect();
        $advances->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        // Process category hierarchies
        $categoryHelper = new CategoryHelper();
        $parentColumns = $categoryHelper->getParentCategoryColumns($this->organization_id);
        $processedRows = $categoryHelper->mapEntryCategories($rows, $parentColumns);
        $maxCategoryDepth = $categoryHelper->getMaxCategoryDepth($rows);

        return view('exports.outflows.check-vouchers', [
            'rows' => $processedRows,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'parentColumns' => $parentColumns,
            'maxCategoryDepth' => $maxCategoryDepth,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Amount Requested Column e.g 12,000.00
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // CAV Item Amount Column e.g 12,000.00
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'Q' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'R' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'S' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
            'X' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }
}
