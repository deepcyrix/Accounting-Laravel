<?php

namespace App\Exports\Reports\CollectionSummary;

use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Services\Reports\CollectionSummary\QueryService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DetailedReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;
    public $category;

    public $dateRanges;
    public $categories;
    public $sort;

    public $direction;

    public function __construct($organization_id, $startDate, $endDate, $period, $category, $categories, $sort = 'collection_date', $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->category = $category;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Collection Summary Detailed";
    }

    public function view(): View
    {
        // ==========================================================
        // Filter Request
        // ==========================================================
        $period = $this->period ? strtolower($this->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $prepareQuery = new QueryService();
        $summaryData = $prepareQuery->prepareDetailedData(
            organization_id: $this->organization_id,
            category: $this->category,
            isPaginated: false,
            startDate: $startDate,
            endDate: $endDate,
            allCategoryIds: $allCategoryIds,
            sort: $this->sort,
            direction: $this->direction,
        );

        return view('exports.reports.collection-summary.detailed', array_merge([
            'period' => $period,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ], $summaryData));
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }
}
