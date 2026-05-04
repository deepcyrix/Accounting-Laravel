<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;

class SearchInput extends Component
{
    public $placeholder;
    public $name;
    public $value = '';
    public $debounce = 500;
    public $table_type = 'livewire';

    public function mount(
        $placeholder = 'Search products...',
        $name = 'search',
        $value = '',
        $debounce = 500,
        $table_type = 'livewire'
    ) {
        $this->placeholder = $placeholder;
        $this->name = $name;
        $this->value = $value ?: request($name, '');
        $this->debounce = $debounce;
        $this->table_type = $table_type;
    }

    #[On('clearSearch')]
    public function resetSearch()
    {
        $this->value = '';

        if ($this->table_type === 'livewire') {
            $this->dispatch('searchUpdated', name: $this->name, value: '');
            $this->dispatch('filterUpdated', name: $this->name, value: '');
        } else {
            $this->dispatch('filter-changed', name: $this->name, value: '');
        }
    }

    public function updatedValue($value)
    {
        if ($this->table_type === 'livewire') {
            $this->dispatch('searchUpdated', name: $this->name, value: $value);
            $this->dispatch('filterUpdated', name: $this->name, value: $value);
        } else {
            $this->dispatch('filter-changed', name: $this->name, value: $value);
        }
    }

    public function render()
    {
        return view('livewire.components.search-input');
    }
}
