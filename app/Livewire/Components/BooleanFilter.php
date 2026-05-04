<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;

class BooleanFilter extends Component
{
    public $label;
    public $name;
    public $field;
    public $trueLabel;
    public $falseLabel;
    public $selected = '';
    public $table_type = 'livewire';
    public $icnAll = 'list';
    public $icnTrue = 'check';
    public $icnFalse = 'x';

    public function mount(
        $label = "Boolean Filter",
        $name = 'boolean_filter',
        $field = 'is_approved',
        $trueLabel = "Yes",
        $falseLabel = "No",
        $selected = '',
        $table_type = 'livewire'
    ) {
        $this->label = $label;
        $this->name = $name;
        $this->field = $field;
        $this->trueLabel = $trueLabel;
        $this->falseLabel = $falseLabel;
        $this->selected = $selected ?: request($name, '');
        $this->table_type = $table_type;
    }

    #[On('clearBooleanFilter')]
    public function resetFilter()
    {
        $this->selected = '';

        if ($this->table_type === 'livewire') {
            $this->dispatch('booleanFilterCleared', field: $this->field);
            $this->dispatch('filterUpdated', name: $this->name, value: '');
        } else {
            $this->dispatch('filter-changed',
                name: $this->name,
                value: '',
                field: $this->field
            );
        }
    }

    public function updatedSelected($value)
    {
        if ($this->table_type === 'livewire') {
            if ($value === 'true') {
                $this->dispatch('booleanFilterApplied',
                    field: $this->field,
                    value: true,
                    operator: '=',
                    display: $this->trueLabel
                );
            } elseif ($value === 'false') {
                $this->dispatch('booleanFilterApplied',
                    field: $this->field,
                    value: false,
                    operator: '=',
                    display: $this->falseLabel
                );
            } else {
                $this->dispatch('booleanFilterCleared', field: $this->field);
            }
            $this->dispatch('filterUpdated', name: $this->name, value: $value);
        } else {
            $this->dispatch('filter-changed',
                name: $this->name,
                value: $value,
                field: $this->field
            );
        }
    }

    public function render()
    {
        return view('livewire.components.boolean-filter');
    }
}
