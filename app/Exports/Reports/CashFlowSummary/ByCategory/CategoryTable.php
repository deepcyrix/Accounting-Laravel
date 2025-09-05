<?php

namespace App\Exports\Reports\CashFlowSummary\ByCategory;

use App\Models\Core\Category;
use App\Models\Reports\CustomReport;
use App\Services\Reports\CashflowSummary\ByCategoryService;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class CategoryTable implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    public $organization_id;
    public $categories;
    public $reportDate;
    public $parent_category;
    public string $title;

    public function __construct($organization_id, $categories, $reportDate, $parent_category = null, string $title = "")
    {
        $this->organization_id = $organization_id;
        $this->categories = $categories;
        $this->reportDate = $reportDate;
        $this->parent_category = $parent_category;
        $this->title = $title;
    }

    public function title(): string
    {
        $title = "Cashflow Summary Report ({$this->title})";
        if ($this->parent_category) {
            $title = "{$this->parent_category->name} Category Breakdown";
        }
        return $title;
    }

    public function view(): View
    {
        $categories = $this->categories;

        $totals = ByCategoryService::calculate(
            $this->organization_id,
            $categories, 
            $this->reportDate
        );

        return view('exports.reports.cashflow-summary.by-category.category-table', array_merge([
            'categories' => $categories
        ], $totals));
    }

    public function columnFormats(): array
    {
        return [];
    }
}
