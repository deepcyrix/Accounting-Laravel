<?php

namespace App\Livewire\Reports\SalesSummaryReport;

use App\Models\Core\Category;
use Livewire\Component;

class ReportParentBreakdownTable extends Component
{
    public Category $parent_category;

    public $categories;
    public $custom_report;
    public $report_id;
    public $groupedSales;
    public $yearlyTotals;
    public $periods;
    public $level = 0;

    public $pdfView = false;

    public function render()
    {
        return view('livewire.reports.sales-summary-report.report-parent-breakdown-table');
    }
}
