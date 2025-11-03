<?php

namespace App\Livewire\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class SearchableSelect extends Component
{
    public $options = [];
    public $selected = null;
    public $placeholder = 'Select an option';
    public $disabled = false;
    public $name = 'custom_select'; 

    public function mount($options = [], $selected = null, $placeholder = 'Select an option', $disabled = false, $name = 'custom_select')
    {
        $this->options = $options;
        $this->selected = $selected;
        $this->placeholder = $placeholder;
        $this->disabled = $disabled;
        $this->name = $name;
    }

    // #[On('sample')]
    public function populateOptions($value)
    {
        $this->options = $value;
    }

    #[On('refresh_disable')]
    public function refreshDisable($value)
    {
        $this->disabled = $value;
        $this->dispatch('$refresh');;
    }

    #[On('refresh_selected')]
    public function refreshSelected($value)
    {
        $this->selected = $value;
        $this->dispatch('$refresh');;
    }

    public function updatedSelected($value)
    {
        $this->dispatch('optionSelected', value: $value);
    }


    public function render()
    {
        return view('livewire.components.searchable-select', [
        ]);
    }
}
