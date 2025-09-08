<?php

namespace App\Exports\Reports\RollingCash\ByCategory;

use App\Exports\Reports\RollingCash\ByCategory\CategoryTable;
use App\Models\Core\Category;
use App\Models\Reports\CustomReport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CategorySheets implements WithMultipleSheets
{

    public $organization_id;
    public CustomReport $custom_report;
    public $reportDate;
    public $has_breakdowns;

    public function __construct($organization_id, CustomReport $custom_report, $reportDate, $has_breakdowns) 
    {
        $this->organization_id = $organization_id;
        $this->custom_report = $custom_report;
        $this->reportDate = $reportDate;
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

        $sheets['Rolling Cashflow Forecast'] = new CategoryTable(
            organization_id: $this->organization_id,
            categories: $categories,
            reportDate: $this->reportDate,
            title: $custom_report->label_name
            // $this->has_breakdowns,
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
                reportDate: $this->reportDate,
                parent_category: $category,
            );

            // Recurse for deeper descendants
            foreach ($category->children as $child) {
                $this->addCategorySheets($sheets, $child);
            }
        }
    }
}
