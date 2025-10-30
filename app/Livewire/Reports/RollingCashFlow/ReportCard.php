<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Models\Core\Category;
use App\Models\Reports\CustomReport;
use Livewire\Component;

class ReportCard extends Component
{

    public $report_id;
    public $reportDate;

    public $pdfView;

    public $has_breakdowns;

    public function mount($report_id, $reportDate, $pdfView = false, $has_breakdowns = false)
    {
        $this->report_id = $report_id;
        $this->reportDate = $reportDate;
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
            // ->select(['id', 'code', 'name', 'color', 'parent_id', '_lft', '_rgt'])
            ->whereIn('code', $categoryIds)
            ->get()
            ->filter(function ($category) use ($categoryIds) {
                return !$category->parent_id || !in_array(optional($category->parent)->code, $categoryIds);
            });

        return view('livewire.reports.rolling-cash-flow.report-card', [
            'categories' => $categories,
            'custom_report' => $custom_report
        ]);
    }
}
