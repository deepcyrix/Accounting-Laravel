<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;

class StatusSelect extends Component
{
    public $label_name;
    public $name;
    public $selected;
    public $options = [];
    public $table_type = 'livewire';

    public function mount(
        $label_name = "Status",
        $name = 'status',
        $options = [],
        $selected = '',
        $table_type = 'livewire'
    ) {
        $this->label_name = $label_name;
        $this->name = $name;
        $this->table_type = $table_type;
        $this->options = !empty($options) ? $options : [
            'all' => 'Show All Status',
            'active' => 'Active',
            'inactive' => 'Inactive',
            'discontinued' => 'Discontinued'
        ];
        $this->selected = $selected ?: request($name, 'all');
    }

    #[On('taskSelectChanged')]
    public function onTaskSelectChanged($data)
    {
        if (($data['name'] ?? null) !== $this->name) return;
        $this->selected = $data['value'] ?? $this->selected;
        $this->updatedSelected($this->selected);
    }

    #[On('statusUpdated')]
    public function updateFromParent($value)
    {
        $this->selected = $value;
    }

    public function updatedSelected($value)
    {
        if ($this->table_type === 'livewire') {
            $this->dispatch('statusChanged', value: $value);
            $this->dispatch('filterUpdated', name: $this->name, value: $value);
        } else {
            $this->dispatch('filter-changed', name: $this->name, value: $value);
        }
    }

    public function render()
    {
        return view('livewire.components.status-select');
    }
}
