<?php

namespace App\Livewire\Reports\CashflowSummaryReport;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\PaymentRequest;
use App\Services\Reports\CashflowSummary\ByCategoryService;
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

        $totals = ByCategoryService::calculate(
            auser()->organization->id,
            $this->categories, 
            $this->reportDate
        );

        return view('livewire.reports.cashflow-summary-report.report-category-row', array_merge([
            'categories' => $this->categories,
        ], $totals));
    }

}
