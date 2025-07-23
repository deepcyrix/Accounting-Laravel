<?php

namespace App\Livewire\Core\Category;

use Illuminate\Database\Eloquent\Model;
use App\Models\Core\Category;
use Livewire\Component;

class AttachCard extends Component
{

    public Model $module; // Generic Eloquent model (e.g., Project, Task, etc.)
    public $categories = [];
    public $search = '';

    public $attachedCategoryIds = [];
    public $attachedCategories = [];

    public function mount(Model $module)
    {
        $this->module = $module;
        $this->attachedCategories = $module->categories()->get()->toArray();
        $this->attachedCategoryIds = $module->categories()->pluck('categories.id')->toArray();
    }

    public function render()
    {
        $query = Category::defaultOrder()
            ->organizationWide()
            ->with('childrens')
            // ->where('id', '!=', $category->id)
            ;
        
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        $categories = $query->get();
        $this->categories = $this->search
            ? $categories
            : $categories->toTree();

        return view('livewire.core.category.attach-card',[
            // 'selectedCategories' => $selectedCategories,
            // 'filteredCategories' => $filteredCategories
        ]);
    }

    public function attachCategory($categoryId)
    {
        // Check if category is already attached
        if ($this->module->categories()->where('categories.id', $categoryId)->exists()) {
            // Detach
            $this->module->categories()->detach($categoryId);

            // Remove from attachedCategoryIds for UI
            $this->attachedCategoryIds = array_filter(
                $this->attachedCategoryIds,
                fn($id) => $id != $categoryId
            );

            $this->attachedCategories = array_filter(
                $this->attachedCategories,
                fn($category) => $category['id'] != $categoryId
            );
        } else {
            // Attach
            $this->module->categories()->attach($categoryId);
            $this->attachedCategoryIds[] = $categoryId;
            $category = Category::find($categoryId);
            if ($category) {
                $this->attachedCategories[] = $category->toArray();
            }
        }
    }
}
