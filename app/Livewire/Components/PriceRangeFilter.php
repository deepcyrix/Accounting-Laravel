<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;

class PriceRangeFilter extends Component
{
    #[Url(as: 'min', history: true)]
    public $min = 0;

    #[Url(as: 'max', history: true)]
    public $max = 1000; // Default max value

    #[Url(as: 'selected-min', history: true)]
    public $selectedMin = 0;

    #[Url(as: 'selected-max', history: true)]
    public $selectedMax = 1000; // Default max value

    public $step = 10;
    public $currency = '₱';
    public $label = 'Price Range';
    public $name = 'price_range';
    public $table_type = 'livewire';

    public function mount(
        $min = 0,
        $max = 1000,
        $selectedMin = null,
        $selectedMax = null,
        $step = 10,
        $currency = '₱',
        $label = 'Price Range',
        $name = 'price_range',
        $table_type = 'livewire'
    ) {
        $this->min = $min;
        $this->max = $max;
        $this->selectedMin = $selectedMin ?? $min;
        $this->selectedMax = $selectedMax ?? $max;
        $this->step = $step;
        $this->currency = $currency;
        $this->label = $label;
        $this->name = $name;
        $this->table_type = $table_type;

        // Check if values exist in request
        if (request($name . '_min')) {
            $this->selectedMin = request($name . '_min');
        }
        if (request($name . '_max')) {
            $this->selectedMax = request($name . '_max');
        }

        $this->emitFilter();
    }

    #[On('clearPriceRange')]
    public function resetFilter()
    {
        $this->selectedMin = $this->min;
        $this->selectedMax = $this->max;
        $this->emitFilter();
    }

    #[On('priceRangeUpdated')]
    public function updateFromParent($min, $max)
    {
        $this->selectedMin = $min;
        $this->selectedMax = $max;
    }

    public function updatedSelectedMin($value)
    {
        // Ensure value is numeric
        $value = is_numeric($value) ? (float) $value : $this->min;

        // Ensure min doesn't exceed max
        if ($value > $this->selectedMax) {
            $this->selectedMin = $this->selectedMax;
        }

        // Ensure min doesn't go below absolute min
        if ($value < $this->min) {
            $this->selectedMin = $this->min;
        }

        // Ensure min doesn't exceed absolute max
        if ($value > $this->max) {
            $this->selectedMin = $this->max;
        }

        $this->emitFilter();
    }

    public function updatedSelectedMax($value)
    {
        // Ensure value is numeric
        $value = is_numeric($value) ? (float) $value : $this->max;

        // Ensure max doesn't go below min
        if ($value < $this->selectedMin) {
            $this->selectedMax = $this->selectedMin;
        }

        // Ensure max doesn't exceed absolute max
        if ($value > $this->max) {
            $this->selectedMax = $this->max;
        }

        $this->emitFilter();
    }

    protected function emitFilter()
    {
        if ($this->table_type === 'livewire') {
            $this->dispatch('priceRangeChanged',
                min: $this->selectedMin,
                max: $this->selectedMax
            );

            $this->dispatch('filterUpdated',
                name: $this->name,
                value: [
                    'min' => $this->selectedMin,
                    'max' => $this->selectedMax
                ]
            );
        } else {
            $this->dispatch('filter-changed',
                name: $this->name,
                value: [
                    'min' => $this->selectedMin,
                    'max' => $this->selectedMax
                ]
            );
        }
    }

    public function getFormattedMinProperty()
    {
        return $this->currency . number_format($this->selectedMin, 2);
    }

    public function getFormattedMaxProperty()
    {
        return $this->currency . number_format($this->selectedMax, 2);
    }

    public function render()
    {
        return view('livewire.components.price-range-filter');
    }
}
