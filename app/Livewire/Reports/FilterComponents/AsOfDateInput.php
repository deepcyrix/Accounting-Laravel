<?php

namespace App\Livewire\Reports\FilterComponents;

use Livewire\Component;

class AsOfDateInput extends Component
{
    public $label_name;
    public $name; // Select name attribute

    public function mount(string $label_name = "As Of Date", string $name = 'reportDate')
    {
        $this->label_name = $label_name;
        $this->name = $name;
    }

    public function render()
    {
        return view('livewire.reports.filter-components.as-of-date-input');
    }
}
