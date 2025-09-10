<?php

namespace App\Exports\Reports\ExpenseSummary\ByCategory;

use App\Services\Reports\ExpenseSummaryReport\PeriodService;
use App\Services\Reports\ExpenseSummaryReport\PrepareDataService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class CategoryTable implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;
    public $categories;
    public $start_month;
    public $end_month;
    public $start_year;
    public $range;
    public $parent_category;
    public string $title;

    public function __construct($organization_id, $categories, $start_month, $end_month, $start_year, $range, $parent_category = null, string $title = "")
    {
        $this->organization_id = $organization_id;
        $this->categories = $categories;
        $this->start_month = $start_month;
        $this->end_month = $end_month;
        $this->start_year = $start_year;
        $this->range = $range;
        $this->parent_category = $parent_category;
        $this->title = $title;
    }

    public function title(): string
    {
        $title = "Expense Summary Report ({$this->title})";
        if ($this->parent_category) {
            $title = "{$this->parent_category->name} Category Breakdown";
        }
        return $title;
    }

    public function view(): \Illuminate\Contracts\View\View
    {

        $service = new PeriodService(
            startYear: $this->start_year,
            range: $this->range,
            startMonth: $this->start_month,
            endMonth: $this->end_month,
        );

        $periods = $service->getPeriodData();
        [$startDate, $endDate] = $service->getDateRange();

        $prepareByCategory = new PrepareDataService();
        $totals = $prepareByCategory->calculateByCategory(
            $this->organization_id,
            $this->categories,
            $periods
        );


        return view('exports.reports.expense-summary.by-category.category-table', array_merge([
            'periods' => $periods,
            'categories' => $this->categories
        ], $totals));
    }

    public function columnFormats(): array
    {
        return [];
    }
}
