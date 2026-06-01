<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;

class PeriodSelect extends Component
{
    public $label_name;
    public $name;
    public $selected;
    public $options = [
        'daily'     => 'Daily',
        'weekly'    => 'Weekly',
        'monthly'   => 'Monthly',
        'quarterly' => 'Quarterly',
        'annually'    => 'Annually',
    ];
    public $table_type = 'livewire';

    public function mount(
        $label_name = "Period",
        $name = 'period',
        $selected = 'daily',
        $table_type = 'livewire'
    ) {
        $this->label_name = $label_name;
        $this->name       = $name;
        $this->selected   = $selected ?: request($name, 'daily');
        $this->table_type = $table_type;
    }

    #[On('periodUpdated')]
    public function updateFromParent($value)
    {
        $this->selected = $value;
    }

    public function updatedSelected($value)
    {
        if ($this->table_type === 'livewire') {
            $this->dispatch('periodChanged', value: $value);
            $this->dispatch('filterUpdated', name: $this->name, value: $value);
        } else {
            $this->dispatch('filter-changed', name: $this->name, value: $value);
        }
    }

    public function render()
    {
        return view('livewire.components.period-select');
    }
}
