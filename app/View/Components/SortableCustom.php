<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Request;
use Illuminate\View\Component;

class SortableCustom extends Component
{

    public $column;

    public $label;

    public $direction;
    /**
     * Create a new component instance.
     */
    public function __construct($column, $label, $direction)
    {
        $this->column = $column;
        $this->label = $label;
        $this->direction = $direction;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $currentSort = $this->column;
        $currentDirection = $this->direction;
        $newDirection = $currentSort == $this->column && $currentDirection === 'asc' ? 'desc' : 'asc';

        $url = Request::fullUrlWithQuery([
            'sort' => $this->column,
            'direction' => $newDirection,
        ]);

        return view('components.sortable-custom', [
            'url' => $url,
            'label' => $this->label
        ]);
    }
}
