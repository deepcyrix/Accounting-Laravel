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

    public $range;

    public $start_month;
    public $end_month;
    public $start_year;

    public $pdfView;

    public $has_breakdowns;

    public function mount(
        $report_id, 
        $range, 
        $start_month = 1,
        $end_month = 12,
        $start_year, 
        $pdfView = false, 
        $has_breakdowns = false
    )
    {
        $this->report_id = $report_id;
        $this->range = $range;
        $this->start_month = $start_month;
        $this->end_month = $end_month;
        $this->start_year = $start_year;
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
            // ->select(['id', 'code', 'name', 'color', 'parent_id'])
            ->whereIn('code', $categoryIds)
            ->get()
            ->filter(function ($category) use ($categoryIds) {
                return !$category->parent_id || !in_array(optional($category->parent)->code, $categoryIds);
            });


        return view('livewire.reports.sales-summary-report.report-card', [
            'categories' => $categories,
            'custom_report' => $custom_report
        ]);
    }
}
