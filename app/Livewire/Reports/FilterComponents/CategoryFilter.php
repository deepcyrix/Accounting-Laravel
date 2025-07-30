<?php

namespace App\Livewire\Reports\FilterComponents;

use App\Models\Core\Category;
use Livewire\Component;

class CategoryFilter extends Component
{
    public $categories = [];
    public array $selectedCategories = [];
    public $search = '';

    public function mount()
    {
        $this->loadCategories();
        $this->selectedCategories = request()->get('categories') ?? [];
    }

    public function updatedSearch()
    {
        $this->loadCategories();
    }

    public function toggleCategory($id)
    {
        if (in_array($id, $this->selectedCategories)) {
            $this->selectedCategories = array_diff($this->selectedCategories, [$id]);
        } else {
            $this->selectedCategories[] = $id;
        }
    }

    public function loadCategories()
    {
        $query = Category::defaultOrder()
            ->organizationWide()
            ->with('childrens');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
            $this->categories = $query->get(); // flat
        } else {
            $this->categories = $query->get()->toTree(); // nested
        }
    }

    public function render()
    {
        return view('livewire.reports.filter-components.category-filter');
    }
}
