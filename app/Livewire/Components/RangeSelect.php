<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use Carbon\Carbon;

class RangeSelect extends Component
{
    public $label_name;
    public $name;
    public $selected;
    public $min;
    public $max;
    public $options = [];
    public $table_type = 'livewire';

    public function mount(
        $label_name = "Year Range",
        $name = 'range',
        $selected = 'all_years',
        $min = 2,
        $max = 5,
        $table_type = 'livewire'
    ) {
        $this->label_name = $label_name;
        $this->name = $name;
        $this->min = $min;
        $this->max = $max;
        $this->table_type = $table_type;
        $this->generateOptions();
        $this->selected = $selected ?: request($name, 'all_years');
    }

    private function generateOptions()
    {
        $currentYear = Carbon::now()->year;
        $this->options = [];
        $this->options['all_years'] = 'All Years';
        $this->options['current_year'] = 'Current Year (' . $currentYear . ')';

        for ($i = $this->min; $i <= $this->max; $i++) {
            $startYear = $currentYear - $i + 1;
            $endYear = $currentYear;
            if ($startYear >= 1900) {
                $key = 'last_' . $i . '_years';
                $this->options[$key] = 'Last ' . $i . ' Years (' . $startYear . '-' . $endYear . ')';
            }
        }
    }

    #[On('rangeUpdated')]
    public function updateFromParent($value)
    {
        $this->selected = $value;
    }

    public function updatedSelected($value)
    {
        if ($this->table_type === 'livewire') {
            $this->dispatch('rangeChanged', value: $value);
            $this->dispatch('filterUpdated', name: $this->name, value: $value);
        } else {
            $this->dispatch('filter-changed', name: $this->name, value: $value);
        }
    }

    public function render()
    {
        return view('livewire.components.range-select');
    }
}
