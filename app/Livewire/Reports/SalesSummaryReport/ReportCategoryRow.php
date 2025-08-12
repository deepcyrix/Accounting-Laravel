<?php

namespace App\Livewire\Reports\SalesSummaryReport;

use App\Models\Core\Category;
use Livewire\Component;

class ReportCategoryRow extends Component
{
    public Category $category;

    public $categories;
    public $custom_report;
    public $report_id;
    public $groupedSales;
    public $yearlyTotals;
    public $periods;
    public $level = 0;

    public $pdfView = false;

    public $has_breakdowns = false;

    public function render()
    {
        // $childrens = $this->category->children()->defaultOrder()->get();
        $childrens = collect([]);
        // if ($this->category->children->isNotEmpty()) {
        //     foreach($this->category->children as $children) {
        //         $childrens->push($children);
        //     }
        // }

        return view('livewire.reports.sales-summary-report.report-category-row', [
            'childrens' => $childrens,
        ]);
    }
}

