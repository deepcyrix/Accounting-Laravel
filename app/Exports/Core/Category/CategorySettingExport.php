<?php

namespace App\Exports\Core\Category;

use App\Models\Core\Category;
use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class CategorySettingExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    public $organization_id;

    public $search;

    public function __construct($organization_id, $search)
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
    }

    public function title(): string
    {
        $organization = Organization::find($this->organization_id);
        return "{$organization->name} Category Setting";
    }

    public function view(): View
    {
        $organization = Organization::find($this->organization_id);
        $search = $this->search;

        $categories = Category::defaultOrder()
            ->where('organization_id', $organization->id)
            ->search($search)
            // ->whereNull('parent_id')
            ->with('childrens')
            ->get();

        $maxLevels = 0;

        $categories->transform(function ($category) use (&$maxLevels) {
            $levels = $category->ancestors->pluck('name')->toArray();
            $levels[] = $category->label_name; // include self as last level

            $category->level_columns = $levels;

            $maxLevels = max($maxLevels, count($levels));

            return $category;
        });

        return view('exports.core.category.category-setting-export', [
            'categories' => $categories,
            'maxLevels' => $maxLevels
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
