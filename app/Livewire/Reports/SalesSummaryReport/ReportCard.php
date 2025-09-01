<?php

namespace App\Livewire\Reports\SalesSummaryReport;

use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Models\Reports\CustomReport;
use App\Services\Reports\SalesSummaryReport\PeriodService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ReportCard extends Component
{
    public $report_id;
    public $start_year;

    public $range;
    public $start_month = 1;
    public $end_month = 12;

    public $pdfView;

    public $has_breakdowns;

    public function mount($report_id, $start_year = null, $range = 5, $pdfView = false, $has_breakdowns = false)
    {
        $this->report_id = $report_id;
        $this->start_year = $start_year;
        $this->range = $range;
        $this->pdfView = $pdfView;
        $this->has_breakdowns = $has_breakdowns;
    }

    public function render()
    {
        $custom_report = CustomReport::with('configurations')
            ->find($this->report_id);

        $categoryIds = $custom_report->getSetting('categories');
        $categories = Category::organizationWide()
            ->defaultOrder()
            ->with('descendants')
            ->select(['id', 'code', 'name', 'color', 'parent_id'])
            ->whereIn('code', $categoryIds)
            ->get()
            ->filter(function ($category) use ($categoryIds) {
                return !$category->parent_id || !in_array(optional($category->parent)->code, $categoryIds);
            });

        $allCategoryIds = Category::
            defaultOrder()
            ->with('descendants')
            ->whereIn('code', $categoryIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('code')->prepend($category->code))
            ->unique()
            ->toArray();

        // Year Period
        $service = new PeriodService(
            startYear: $this->start_year,
            range: $this->range,
            startMonth: $this->start_month,
            endMonth: $this->end_month,
        );

        $periods = $service->getPeriodData();
        [$startDate, $endDate] = $service->getDateRange();

        $invoices = Invoice::organizationWide()
            ->with(['categories', 'categories.descendants'])
            ->whereBetween('inv_date', [$startDate, $endDate])
            ->whereHas('categories', function ($q) use ($allCategoryIds) {
                $q->whereIn('categories.code', $allCategoryIds);
            })
            ->get(['id', 'subtotal_sales', 'inv_date']);

        
        $groupedSales = [];

        foreach ($allCategoryIds as $code) {
            // Find the category and get all descendant IDs including itself
            $category = Category::where('code', $code)->first();
            if (!$category) continue;

            $categoryIds = $category->descendants()->pluck('code')->push($category->code);

            foreach ($periods['years'] as $year) {
                $total = $invoices->filter(function ($invoice) use ($categoryIds, $year) {
                    return $invoice->inv_date->format('Y') == $year &&
                        $invoice->categories->pluck('code')->intersect($categoryIds)->isNotEmpty();
                })->sum('subtotal_sales');

                $groupedSales[$code][$year] = $total;
            }
        }

        $yearlyTotals = $invoices->groupBy(function ($invoice) {
            return Carbon::parse($invoice->inv_date)->format('Y');
        })->map(function ($group) {
            return $group->sum('subtotal_sales');
        });


        return view('livewire.reports.sales-summary-report.report-card', [
            'periods' => $periods,
            'groupedSales' => $groupedSales,
            'yearlyTotals' => $yearlyTotals,
            'categories' => $categories,
            'custom_report' => $custom_report
        ]);
    }
}
