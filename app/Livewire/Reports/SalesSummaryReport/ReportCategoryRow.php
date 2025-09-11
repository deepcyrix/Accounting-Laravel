<?php

namespace App\Livewire\Reports\SalesSummaryReport;

use App\Models\Core\Category;
use App\Services\Reports\SalesSummaryReport\PeriodService;
use App\Services\Reports\SalesSummaryReport\PrepareDataService;
use Livewire\Component;

class ReportCategoryRow extends Component
{
    public $categories;
    public $custom_report;
    public $report_id;
    public $range;

    public $start_month;
    public $end_month;
    public $start_year;
    public $level = 0;
    public $pdfView = false;

    public $has_breakdowns = false;

    public array $showChildren = [];

    public function mount(
        $report_id,
        $start_month = 1,
        $end_month = 12,
        $start_year = null, 
        $range = 5, 
        $pdfView = false,
        $has_breakdowns = false
    )
    {
        $this->report_id = $report_id;
        $this->start_month = $start_month;
        $this->end_month = $end_month;
        $this->start_year = $start_year;
        $this->range = $range;
        $this->pdfView = $pdfView;
        $this->has_breakdowns = $has_breakdowns;
    }

    public function toggle($categoryId)
    {
        $this->showChildren[$categoryId] = !($this->showChildren[$categoryId] ?? false);
        // Dispatch browser event for scroll
        if ($this->showChildren[$categoryId]) {
            $this->dispatch('scroll-to-breakdown', ['id' => "breakdown-{$categoryId}"]);
        }
    }

    public function render()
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
            auser()->organization->id,
            $this->categories,
            $periods
        );

        return view('livewire.reports.sales-summary-report.report-category-row', [
            'categories' => $this->categories,
            'periods' => $periods,
        ], $totals);
    }
}

