<?php

namespace App\Livewire\Reports\FilterComponents;

use Livewire\Component;

class RangeSelect extends Component
{
    public string $name = 'range';
    public int $min = 1;
    public int $max = 5;
    public string $label_name = 'Select Range';
    public $selected; // Holds the current selection
    public array $options = [];

    public function mount(
        string $name = 'range',
        int $min = 1,
        int $max = 5,
        string $label_name = 'Select Range',
        $selected = null
    ) {
        $this->name = $name;
        $this->min = $min;
        $this->max = $max;
        $this->label_name = $label_name;
        $this->selected = $selected ?? $min;

        // Generate options dynamically
        $this->options = collect(range($this->min, $this->max))
            ->mapWithKeys(fn ($num) => [$num => "{$num} Year" . ($num > 1 ? 's' : '')])
            ->toArray();
    }

    public function render()
    {
        return view('livewire.reports.filter-components.range-select');
    }
}
