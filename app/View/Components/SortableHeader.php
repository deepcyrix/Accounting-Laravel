<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Request;
use Illuminate\View\Component;

class SortableHeader extends Component
{
    public $column;

    public $label;

    public $default;

    public $title;

    /**
     * Create a new component instance.
     */
    public function __construct($column, $label = null, $default = null, $title = null)
    {
        $this->column = $column;
        $this->label = $label;
        $this->default = $default;
        $this->title = $title;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $currentSort = request()->get('sort');
        $currentDirection = request()->get('direction', 'asc');
        $active = $currentSort !== null && $currentSort === $this->column;
        $nextDirection = $active && $currentDirection === 'asc' ? 'desc' : 'asc';

        $url = Request::fullUrlWithQuery([
            'sort' => $this->column,
            'direction' => $nextDirection,
            'page' => null,
        ]);

        $iconClass = $active
            ? ($currentDirection === 'asc' ? 'ti-arrow-up' : 'ti-arrow-down')
            : 'ti-arrows-sort';

        return view('components.sortable-header', [
            'url' => $url,
            'label' => $this->label,
            'iconClass' => $iconClass,
            'title' => $this->title,
        ]);
    }
}
