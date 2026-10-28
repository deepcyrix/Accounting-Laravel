<?php

namespace App\Exports\Outflows;

use App\Helpers\CategoryHelper;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class BudgetAllocationExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;

    public $status;

    public $recon_status;

    public function __construct($organization_id, $search, $startDate, $endDate, $status = null, $recon_status = null)
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
        $this->recon_status = $recon_status;
    }

    public function query(): Builder
    {
        $periodIds = BudgetAllocationPeriod::bankReconPeriodIds($this->recon_status);

        $advances = BudgetAllocation::query()
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, listStatuses('budget-allocations', null))
            ->when($periodIds !== null, function ($query) use ($periodIds) {
                $query->whereIn('budget_allocation_period_id', $periodIds);
            })
            ->search($this->search)
            ->with('allocationItems')
            ->orderBy('approx_date', 'asc')
            ->latest();
        if ($this->startDate && $this->endDate) {
            $advances = $advances->whereBetween('approx_date', [$this->startDate, $this->endDate]);
        }

        return $advances;
    }

    public function view(): View
    {
        $startDate = $this->startDate;
        $endDate = $this->endDate;
        $advances = $this->query();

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

        return view('exports.outflows.budget-allocations', [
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
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Amount Column e.g 12,000.00
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // BAID Item Amount Column e.g 12,000.00
        ];
    }
}
