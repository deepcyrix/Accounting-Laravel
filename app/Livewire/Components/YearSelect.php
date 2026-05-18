<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use Carbon\Carbon;

class YearSelect extends Component
{
    public $label_name;
    public $name;
    public $selected;
    public $years = [];
    public $table_type = 'livewire';

    public function mount(
        $label_name = "Filter by Year",
        $name = 'year',
        $selected = null,
        $table_type = 'livewire'
    ) {
        $this->label_name = $label_name;
        $this->name = $name;
        $this->table_type = $table_type;
        $this->generateYears();
        $this->selected = $selected ?? request($name, null);
    }

    private function generateYears()
    {
        $currentYear = Carbon::now()->year;
        $this->years = [];
        $this->years[null] = 'All Years';
        for ($year = $currentYear; $year >= 2000; $year--) {
            $this->years[$year] = (string) $year;
        }
    }

    #[On('taskSelectChanged')]
    public function onTaskSelectChanged($data)
    {
        if (($data['name'] ?? null) !== $this->name) return;
        $this->selected = $data['value'] ?? $this->selected;
        $this->updatedSelected($this->selected);
    }

    #[On('yearUpdated')]
    public function updateFromParent($value)
    {
        $this->selected = $value;
    }

    public function updatedSelected($value)
    {
        // Convert to int if not null
        $value = $value !== null ? (int)$value : null;

        if ($this->table_type === 'livewire') {
            $this->dispatch('yearChanged', value: $value);
            $this->dispatch('filterUpdated', name: $this->name, value: $value);
        } else {
            $this->dispatch('filter-changed', name: $this->name, value: $value);
        }
    }

    public function render()
    {
        return view('livewire.components.year-select');
    }
}
