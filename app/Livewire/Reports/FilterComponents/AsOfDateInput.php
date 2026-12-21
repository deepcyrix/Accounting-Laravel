<?php

namespace App\Livewire\Reports\FilterComponents;

use Livewire\Component;

class AsOfDateInput extends Component
{
    public $label_name;

    public $name; // Select name attribute

    public $selected;

    public function mount(string $label_name = 'As Of Date', string $name = 'reportDate', ?string $selected = null)
    {
        $this->label_name = $label_name;
        $this->name = $name;
        $this->selected = $selected;
    }

    public function render()
    {
        return view('livewire.reports.filter-components.as-of-date-input');
    }
}
