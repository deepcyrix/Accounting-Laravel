<?php

namespace App\Livewire\Core\Category;

use App\Models\Core\Category;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ListTable extends Component
{
    // use WithPagination;
    // use WithoutUrlPagination;

    public function render()
    {
        $categories = Category::organizationWide()
            ->whereNull('parent_id')
            ->with('childrens')
            ->paginate(10);
            // ->get();

        return view('livewire.core.category.list-table', [
            'categories' => $categories
        ]);
    }
}
