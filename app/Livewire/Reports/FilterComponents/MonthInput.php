<?php

namespace App\Livewire\Reports\FilterComponents;

use Livewire\Component;

class MonthInput extends Component
{
    public string $label_name;

    public string $name;

    public function mount(string $label_name = 'Month', string $name = 'month'): void
    {
        $this->label_name = $label_name;
        $this->name = $name;
    }

    public function render()
    {
        return view('livewire.reports.filter-components.month-input');
    }
}
