<?php

namespace App\Livewire\Reports\FilterComponents;

use Livewire\Component;

class YearSelect extends Component
{
    public $name;
    public $year;

    public function mount($name = 'year',$year = null)
    {
        $this->name = $name;
        $this->year = $year;
    }
    public function render()
    {
        return view('livewire.reports.filter-components.year-select');
    }
}
