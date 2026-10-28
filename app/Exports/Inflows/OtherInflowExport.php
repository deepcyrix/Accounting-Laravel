<?php

namespace App\Exports\Inflows;

use App\Helpers\CategoryHelper;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowPeriod;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class OtherInflowExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;
    // public string $category;

    public $status;

    public $recon_status;

    public function __construct(
        $organization_id, 
        $search,
        $startDate, 
        $endDate, 
        $status = null,
        $recon_status = null,
    )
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
        $periodIds = OtherInflowPeriod::bankReconPeriodIds($this->recon_status);

        $others = OtherInflow::query()
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, listStatuses('other-inflows', null))
            ->when($periodIds !== null, function ($query) use ($periodIds) {
                $query->whereIn('other_inflow_period_id', $periodIds);
            })
            ->search($this->search)
            ->with(['items', 'latestStatus', 'otherInflowPeriod'])
            ->latest();
        if ($this->startDate && $this->endDate) {
            $others = $others->whereBetween('expected_date', [$this->startDate, $this->endDate]);
        }

        return $others;
    }

    public function view(): View
    {
        $others = $this->query();

        $rows = collect();
        $others->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        // Process category hierarchies
        $categoryHelper = new CategoryHelper();
        $parentColumns = $categoryHelper->getParentCategoryColumns($this->organization_id);
        $processedRows = $categoryHelper->mapEntryCategories($rows, $parentColumns);
        $maxCategoryDepth = $categoryHelper->getMaxCategoryDepth($rows);

        return view('exports.inflows.other-inflows', [
            'rows' => $processedRows,
            'parentColumns' => $parentColumns,
            'maxCategoryDepth' => $maxCategoryDepth,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Amount Column e.g 12,000.00
            'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Expected Amount Column e.g 12,000.00
        ];
    }
}
