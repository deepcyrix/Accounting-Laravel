<?php

namespace App\Livewire\Core\Category;

use App\Models\Core\Category;
use Livewire\Component;

class RowTree extends Component
{
    public Category $category;
    public $allCategories;
    public int $level = 0;

    public function render()
    {
        $childrens = collect([]);
        if ($this->category->children->isNotEmpty()) {
            foreach($this->category->children as $children) {
                $childrens->push($children);
            }
        }

        return view('livewire.core.category.row-tree', [
            'childrens' => $childrens,
        ]);
    }
}
