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

    public $isEditable;

    public function mount(Model $module, $isEditable = true)
    {
        $this->module = $module;
        $this->attachedCategories = $module->categories()->get()->toArray();
        $this->attachedCategoryIds = $module->categories()->pluck('categories.id')->toArray();
        $this->isEditable = $isEditable;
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
        $category = Category::with('parent', 'descendants')->find($categoryId);

        if (!$category) return;

        // ❌ Prevent if category is disabled
        if (in_array($categoryId, $this->getDisabledCategoryIds())) {
            return;
        }

        // ✅ Toggle attach/detach
        if ($this->module->categories()->where('categories.id', $categoryId)->exists()) {
            $this->module->categories()->detach($categoryId);
            if (method_exists($this->module, 'mirrorCategory')) {
                $this->module->mirrorCategory();
            }

            $this->attachedCategoryIds = array_filter(
                $this->attachedCategoryIds,
                fn($id) => $id != $categoryId
            );

            $this->attachedCategories = array_filter(
                $this->attachedCategories,
                fn($c) => $c['id'] != $categoryId
            );

            return;
        }

        // ✅ No conflicts — proceed with attach
        $this->module->categories()->attach($categoryId);
        if (method_exists($this->module, 'mirrorCategory')) {
            $this->module->mirrorCategory();
        }
        $this->attachedCategoryIds[] = $categoryId;
        $this->attachedCategories[] = $category->toArray();
    }


    public function getDisabledCategoryIds()
    {
        $disabled = collect();
        $attached = collect($this->attachedCategoryIds);

        // Get all ancestors (up the tree) of attached categories
        $allAncestors = $attached->flatMap(function ($id) {
            $category = Category::find($id);
            return $category ? $category->ancestors()->pluck('id')->push($category->id) : [];
        })->unique();

        foreach ($allAncestors as $ancestorId) {
            $category = Category::find($ancestorId);
            if (!$category || !$category->parent_id) continue; // skip root

            // Get siblings of the ancestor
            $siblings = $category->siblings()->pluck('id');

            // Get descendants of siblings
            $siblingDescendants = Category::whereIn('id', $siblings)
                ->with('descendants')
                ->get()
                ->flatMap(fn($sibling) => $sibling->descendants->pluck('id'));

            $disabled = $disabled
                ->merge($siblings)
                ->merge($siblingDescendants);
        }

        // Remove already-attached from disabled list
        return $disabled->diff($attached)->unique()->toArray();
    }

    public function getDisabledCategoryIdsProperty()
    {
        return $this->getDisabledCategoryIds();
    }
}
