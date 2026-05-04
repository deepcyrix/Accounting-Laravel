<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;

class PinpointSearchInput extends Component
{
    public $searchTypeOptions = [];
    public $placeholder = 'Search...';
    public $name = 'pinpoint_search';
    public $selectedType = '';
    public $searchValue = '';
    public $debounce = 500;
    public $table_type = 'livewire';

    public function mount(
        $searchTypeOptions = [],
        $placeholder = 'Search...',
        $name = 'pinpoint_search',
        $selectedType = '',
        $searchValue = '',
        $debounce = 500,
        $table_type = 'livewire'
    ) {
        $this->searchTypeOptions = $searchTypeOptions;
        $this->placeholder = $placeholder;
        $this->name = $name;
        $this->selectedType = $selectedType ?: array_key_first($searchTypeOptions) ?: '';
        $this->searchValue = $searchValue ?: request($name . '_value', '');
        $this->debounce = $debounce;
        $this->table_type = $table_type;

        if (request($name . '_type')) {
            $this->selectedType = request($name . '_type');
        }
    }

    #[On('clearPinpointSearch')]
    public function resetSearch()
    {
        $this->searchValue = '';

        if ($this->table_type === 'livewire') {
            $this->dispatch('pinpointSearchCleared', type: $this->selectedType);
            $this->dispatch('filterUpdated', name: $this->name . '_value', value: '');
        } else {
            $this->dispatch('filter-changed', name: $this->name . '_value', value: '');
        }
    }

    public function updatedSelectedType($value)
    {
        $this->emitSearch();
    }

    public function updatedSearchValue($value)
    {
        $this->emitSearch();
    }

    private function emitSearch()
    {
        if ($this->table_type === 'livewire') {
            if (!empty($this->selectedType) && !empty($this->searchValue)) {
                $this->dispatch('pinpointSearchApplied',
                    search: [
                        'type' => $this->selectedType,
                        'value' => $this->searchValue,
                        'field' => $this->selectedType
                    ]
                );
            } elseif (empty($this->searchValue)) {
                $this->dispatch('pinpointSearchCleared', type: $this->selectedType);
            }
            $this->dispatch('filterUpdated', name: $this->name . '_type', value: $this->selectedType);
            $this->dispatch('filterUpdated', name: $this->name . '_value', value: $this->searchValue);
        } else {
            $this->dispatch('filter-changed', name: $this->name . '_type', value: $this->selectedType);
            $this->dispatch('filter-changed', name: $this->name . '_value', value: $this->searchValue);
        }
    }

    private function getFieldFromType($type)
    {
        return $type;
    }

    public function getDynamicPlaceholderProperty()
    {
        if ($this->selectedType && isset($this->searchTypeOptions[$this->selectedType])) {
            return "Search by {$this->searchTypeOptions[$this->selectedType]}...";
        }
        return $this->placeholder;
    }

    public function render()
    {
        return view('livewire.components.pinpoint-search-input');
    }
}
