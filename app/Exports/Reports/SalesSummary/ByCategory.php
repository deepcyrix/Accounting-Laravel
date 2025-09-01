<?php

namespace App\Exports\Reports\SalesSummary;

use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Models\Reports\CustomReport;
use App\Services\Reports\SalesSummaryReport\PeriodService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class ByCategory implements FromView, ShouldAutoSize, WithColumnFormatting,WithTitle
{

    public $organization_id;
    public CustomReport $custom_report;
    public $start_year;
    public $range;
    public $has_breakdowns;

    public function __construct($organization_id, CustomReport $custom_report, $start_year, $range, $has_breakdowns)
    {
        $this->organization_id = $organization_id;
        $this->custom_report = $custom_report;
        $this->start_year = $start_year;
        $this->range = $range;
        $this->has_breakdowns = $has_breakdowns;
    }


    public function title(): string
    {
        return "Sales Summary Report ({$this->custom_report->label_name})";
    }

    public function view(): View
    {
        $categoryIds = $this->custom_report->getSetting('categories');
        $categories = Category::where('organization_id', $this->organization_id)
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
            startMonth: 1,
            endMonth: 12,
        );

        $periods = $service->getPeriodData();
        [$startDate, $endDate] = $service->getDateRange();

        $invoices = Invoice::where('organization_id', $this->organization_id)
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

        return view('exports.reports.sales-summary.by-category', [
            'periods' => $periods,
            'groupedSales' => $groupedSales,
            'yearlyTotals' => $yearlyTotals,
            'categories' => $categories,
            'custom_report' => $this->custom_report,
            'has_breakdowns' => $this->has_breakdowns,
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
