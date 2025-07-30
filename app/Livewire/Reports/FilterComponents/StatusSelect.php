<?php

namespace App\Livewire\Reports\FilterComponents;

use Livewire\Component;

class StatusSelect extends Component
{
    public $label_name;
    public $name; // Select name attribute
    public $options;

    public ?string $selected = null;

    public function mount(string $label_name = "Status", string $name = 'status', array $options = [])
    {
        $this->label_name = $label_name;
        $this->name = $name;
        $this->options = $options;

        $this->selected = request()->get($name, '');
    }

    public function render()
    {
        return view('livewire.reports.filter-components.status-select');
    }
}
