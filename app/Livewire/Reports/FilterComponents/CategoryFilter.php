<?php

namespace App\Livewire\Reports\FilterComponents;

use App\Models\Core\Category;
use Livewire\Component;
use Livewire\Attributes\On;

class CategoryFilter extends Component
{
    public $categories = [];
    public array $selectedCategories = [];
    public $search = '';

    public $isDisablingChild;

    public $allCategories;

    public function mount($isDisablingChild = false)
    {
        $this->loadCategories();
        $this->selectedCategories = request()->get('categories') ?? [];
        $this->isDisablingChild = $isDisablingChild;
    }

    public function updatedSearch()
    {
        $this->loadCategories();
    }

    public function toggleCategory($id)
    {
        $category = $this->allCategories->firstWhere('code', $id);
        $thisRootId = $category->ancestors->isEmpty()
            ? $category->id
            : $category->ancestors->first()->id;

        $selectedRootIds = Category::whereIn('code', $this->selectedCategories)
            ->get()
            ->map(fn($c) => $c->ancestors()->count() === 0 ? $c->id : $c->ancestors()->first()->id)
            ->unique()
            ->values();
        if ($this->selectedCategories && !$this->isSameRoot($thisRootId, $selectedRootIds)) {
            return;
        }

        if (in_array($id, $this->selectedCategories)) {
            $this->selectedCategories = array_diff($this->selectedCategories, [$id]);
        } else {
            $this->selectedCategories[] = $id;
        }
    }


    private function isSameRoot($thisRootId, $selectedRootIds)
    {
        return count($selectedRootIds) === 0 || $selectedRootIds->contains($thisRootId);
    }

    public function getDisabledCategoryCodesProperty()
    {
        if (empty($this->selectedCategories)) return [];

        // Find the root of the first selected category
        $selectedRoot = Category::whereIn('code', $this->selectedCategories)
            ->get()
            ->map(fn($c) => $c->ancestors()->count() === 0 ? $c->id : $c->ancestors()->first()->id)
            ->unique()
            ->first();

        if (!$selectedRoot) return [];

        // Collect descendants of all selected categories
        $descendantCodes = collect([]);
        if ($this->isDisablingChild) {
            $descendantCodes = Category::whereIn('code', $this->selectedCategories)
                ->with('descendants')
                ->get()
                ->flatMap(fn($c) => $c->descendants->pluck('code'))
                ->toArray();
        }
        

        // Build disabled codes: categories not under the same root + descendants
        $disabled = $this->allCategories
            ->filter(function ($cat) use ($selectedRoot) {
                $rootId = $cat->ancestors->isEmpty() ? $cat->id : $cat->ancestors->first()->id;
                return $rootId !== $selectedRoot;
            })
            ->pluck('code')
            ->merge($descendantCodes)
            ->unique()
            ->toArray();

        return $disabled;
    }

    public function loadCategories()
    {
        $this->allCategories = Category::defaultOrder()
            ->organizationWide()
            ->with('ancestors', 'descendants', 'childrens')
            ->get();

        $this->categories = $this->search
            ? $this->allCategories->filter(fn($c) => str_contains(strtolower($c->name), strtolower($this->search)))
            : $this->allCategories->toTree();
    }

    #[On('loadSelectedCategories')]
    public function setSelectedCategories($categories)
    {
        $value = collect($categories)
            ->firstWhere('key', 'categories')['value'] ?? [];
        $this->selectedCategories = $value;
    }

    public function render()
    {
        return view('livewire.reports.filter-components.category-filter');
    }
}
