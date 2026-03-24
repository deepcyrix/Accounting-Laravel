<?php

namespace App\Livewire\Core\Category;

use App\Models\Core\Category;
use Livewire\Attributes\On; 
use Livewire\Component;

class FormInput extends Component
{
    public $category_id;
    public $categories = [];
    public $name;
    // public $user_code;
    public $description;
    public $parent_id = "";
    public $color = '#206bc4';

    public $type = 'create';
    public $hasParent = false;

    #[On('loadForm')]
    public function typeForm($type, $id = null)
    {
        // $this->skipRender();
        $this->type = $type;
        if ($id) {
            $category = Category::find(decrypt($id));
            $this->category_id = $category->id;
            // Exclude current category from the list
            $this->categories = Category::defaultOrder()
                ->organizationWide()
                ->where('id', '!=', $category->id)
                ->get()
                ->toTree();
            $this->name = $category->name;
            // $this->user_code = $category->user_code;
            $this->description = $category->description;

            $this->parent_id = $category->parent_id ?? "";
            $this->hasParent = !is_null($category->parent_id);
            // $this->dispatch('init_select2',['parent_id' => $this->parent_id]);

            $this->color = $category->color;
        }
        else {
            $this->category_id = null;
            // $this->user_code = null;
            $this->name = null;
            $this->description = null;
            $this->parent_id = "";
            // $this->dispatch('init_select2',['parent_id' => $this->parent_id]);
            $this->color =  '#206bc4';
            $this->categories = Category::defaultOrder()
                ->organizationWide()
                ->get()
                ->toTree();
        }
        
    }

    public function render()
    {
        // $this->categories = collect([]);

        return view('livewire.core.category.form-input', [
            // 'categories' => $categories
        ]);
    }
}
