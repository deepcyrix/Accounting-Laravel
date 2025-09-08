<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\PaymentRequest;
use App\Services\Reports\RollingForecast\ByCategoryService;
use Carbon\Carbon;
use Livewire\Component;

class ReportCategoryRow extends Component
{
    public $categories;
    public $custom_report;
    public $report_id;
    public $reportDate;
    public $level = 0;
    public $pdfView = false;

    public $has_breakdowns = false;

    public array $showChildren = [];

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
        $date = Carbon::parse($this->reportDate);

        $categoryService = new ByCategoryService();
        $totals = $categoryService->calculate(
            auser()->organization->id,
            $this->categories, 
            $this->reportDate
        );

        return view('livewire.reports.rolling-cash-flow.report-category-row', array_merge([
            'categories' => $this->categories,
        ], $totals));
    }

}

