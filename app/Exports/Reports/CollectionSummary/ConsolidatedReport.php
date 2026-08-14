<?php

namespace App\Exports\Reports\CollectionSummary;

use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ConsolidatedReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public $categories;

    public $sort;

    public $direction;

    public function __construct($organization_id, $startDate, $endDate, $period, $categories, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Collection Summary Report Consolidated";
    }

    public function view(): View
    {
        $period = $this->period ? strtolower($this->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators[$period];

        $invoice_collections = [];
        $sum_invoice_collections = [];
        $categories = ['sales', 'service', 'progress-billing'];
        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        // Pre-build the valid ranges condition
        $rangeConditions = function ($query) use ($startDate, $endDate) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
            $query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
        };

        $endOfRanges = [];
        // Loop through categories to fetch invoices and calculate totals
        foreach ($categories as $category) {
            $invoicesQuery = Invoice::where('organization_id', $this->organization_id)
                ->with(['histories' => $rangeConditions]) // Eager-load filtered histories
                ->where('category', $category) // Filter by category
                ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                })
                ->whereHas('histories', $rangeConditions) // Filter invoices with matching histories
                ->get();

            // Process each range
            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

                // Calculate the total for this category and range
                $invoice_collections[$category][$range['end_date']] = $invoicesQuery->flatMap(function ($invoice) use ($timeStampStart, $timeStampEnd) {
                    return $invoice->histories
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.amount');
                })->sum();
            }
        }

        foreach($validRanges as $range){
            $totalSales = $invoice_collections['sales'][$range['end_date']];
            $totalService = $invoice_collections['service'][$range['end_date']];
            $totalProgressBilling = $invoice_collections['progress-billing'][$range['end_date']];
            $sum_invoice_collections[$range['end_date']] = $totalSales + $totalService + $totalProgressBilling;
            array_push($endOfRanges, $range['end_date']);
        }

        $dateRanges = $endOfRanges;

        $categoryOrder = ['sales', 'service', 'progress-billing'];
        $sortDate = $this->sort;
        $direction = strtolower($this->direction) === 'desc' ? 'desc' : 'asc';
        if ($sortDate && in_array($sortDate, $dateRanges, true)) {
            usort($categoryOrder, function ($a, $b) use ($invoice_collections, $sortDate, $direction) {
                $cmp = $invoice_collections[$a][$sortDate] <=> $invoice_collections[$b][$sortDate];
                return $direction === 'desc' ? -$cmp : $cmp;
            });
        }

        return view('exports.reports.collection-summary.consolidated', [
            'period' => $period,
            'dateRanges' => $dateRanges, 
            'invoice_collections' => $invoice_collections,
            'sum_invoice_collections' => $sum_invoice_collections,
            'categoryOrder' => $categoryOrder
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
