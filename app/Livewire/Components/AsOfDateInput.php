<?php
namespace App\Livewire\Components;

use Livewire\Component;

class AsOfDateInput extends Component
{
    public $label_name;
    public $name;
    public $value;
    public $table_type = 'livewire';

    public function mount(
        $label_name = "As Of Date",
        $name = 'as_of_date',
        $value = '',
        $table_type = 'livewire'
    ) {
        $this->label_name   = $label_name;
        $this->name         = $name;
        $this->value        = $value ?: request($name, '');
        $this->table_type   = $table_type;
    }

    /**
     * Called by Alpine when a date is selected.
     * $rawDate is always Y-m-d coming from the JS formatDate().
     */
    public function setValue(string $rawDate): void
    {
        $this->value = $rawDate; // stored as Y-m-d

        if ($this->table_type === 'livewire') {
            $this->dispatch('filterUpdated', name: $this->name, value: $this->value);
        } else {
            $this->dispatch('filter-changed', name: $this->name, value: $this->value);
        }
    }

    public function clearValue(): void
    {
        $this->value = '';
        if ($this->table_type === 'livewire') {
            $this->dispatch('filterUpdated', name: $this->name, value: '');
        } else {
            $this->dispatch('filter-changed', name: $this->name, value: '');
        }
        $this->dispatch('aod-cleared');
    }

    public function render()
    {
        return view('livewire.components.as-of-date-input');
    }
}
