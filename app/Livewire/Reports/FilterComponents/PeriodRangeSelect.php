<?php

namespace App\Livewire\Reports\FilterComponents;

use Livewire\Component;
use Livewire\Attributes\On;

class PeriodRangeSelect extends Component
{
    public $name;
    public ?string $selected = null;
    public string $period = 'Daily'; // default

    public function mount(string $name = 'period_range', $period = 'Daily')
    {
        $this->name = $name;
        $this->selected = request()->get($name, '');
        $this->period = request()->get('period', $period);
    }

    #[On('periodChanged')]
    public function updatePeriod($value)
    {
        $this->period = $value;
        $this->dispatch('initDateRangePicker', period: $this->period);
    }

    public function render()
    {
        return view('livewire.reports.filter-components.period-range-select');
    }
}

