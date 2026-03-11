<?php

namespace App\Exports\Reports\ExpenseSummary\ByCategory;

use App\Models\Core\Category;
use App\Exports\Reports\ExpenseSummary\ByCategory\CategoryTable;
use App\Models\Reports\CustomReport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CategorySheets implements WithMultipleSheets
{
    public $organization_id;
    public CustomReport $custom_report;

    public $start_month;
    public $end_month;
    public $start_year;
    public $range;
    public $has_breakdowns;

    public function __construct($organization_id, CustomReport $custom_report, $start_month, $end_month, $start_year, $range, $has_breakdowns) 
    {
        $this->organization_id = $organization_id;
        $this->custom_report = $custom_report;
        $this->start_month = $start_month;
        $this->end_month = $end_month;
        $this->start_year = $start_year;
        $this->range = $range;
        $this->has_breakdowns = $has_breakdowns;
    }

    public function sheets(): array
    {
        $sheets = [];

        $custom_report = $this->custom_report;

        $categoryIds = $custom_report->getSetting('categories');
        $categories = Category::where('organization_id', $this->organization_id)
            ->defaultOrder()
            ->with('descendants')
            ->select(['id', 'code', 'name', 'color', 'parent_id', '_lft', '_rgt'])
            ->whereIn('code', $categoryIds)
            ->get()
            ->filter(function ($category) use ($categoryIds) {
                return !$category->parent_id || !in_array(optional($category->parent)->code, $categoryIds);
            });

        $sheets[] = new CategoryTable(
            organization_id: $this->organization_id,
            categories: $categories,
            start_month: $this->start_month,
            end_month: $this->end_month,
            start_year: $this->start_year,
            range: $this->range,
            title: $custom_report->label_name
        );

        if ($this->has_breakdowns) {
            foreach ($categories as $category) {
                $this->addCategorySheets($sheets, $category);
            }
        }

        return $sheets;
    }

    protected function addCategorySheets(array &$sheets, Category $category): void
    {
        if ($category->children->isNotEmpty()) {
            // One sheet for this category’s immediate children
            $sheets[] = new CategoryTable(
                organization_id: $this->organization_id,
                categories: $category->children,
                start_month: $this->start_month,
                end_month: $this->end_month,
                start_year: $this->start_year,
                range: $this->range,
                parent_category: $category,
            );

            // Recurse for deeper descendants
            foreach ($category->children as $child) {
                $this->addCategorySheets($sheets, $child);
            }
        }
    }
}
