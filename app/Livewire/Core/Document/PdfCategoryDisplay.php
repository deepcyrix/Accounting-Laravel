<?php

namespace App\Livewire\Core\Document;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class PdfCategoryDisplay extends Component
{
    public Model $document;

    public array $categoryGroups = [];

    public function mount(Model $document): void
    {
        $this->document = $document;
        $this->loadCategoryGroups();
    }

    protected function loadCategoryGroups(): void
    {
        if (!method_exists($this->document, 'pdfDocumentSetting') || !method_exists($this->document, 'categories')) {
            return;
        }

        $setting = $this->document->pdfDocumentSetting();

        if (!$setting) {
            return;
        }

        $taggedCategories = $this->document->categories;

        $this->categoryGroups = $setting->selectedParentCategories()
            ->with('childrens')
            ->get()
            ->map(function ($parentCategory) use ($taggedCategories) {
                return [
                    'parent' => $parentCategory,
                    'children' => $taggedCategories->whereIn(
                        'id',
                        $parentCategory->childrens->pluck('id')
                    ),
                ];
            })
            ->filter(fn ($categoryGroup) => $categoryGroup['children']->isNotEmpty())
            ->values()
            ->all();
    }

    public function render()
    {
        return view('livewire.core.document.pdf-category-display');
    }
}
