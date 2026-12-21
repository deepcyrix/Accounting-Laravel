<?php

namespace App\Livewire\Reports\FilterComponents;

use Livewire\Attributes\On;
use Livewire\Component;

class PeriodRangeSelect extends Component
{
    public $name;

    public ?string $selected = null;

    public string $period = 'Daily'; // default

    public ?array $ranges = null;

    public function mount(string $name = 'period_range', $period = 'Daily', ?array $ranges = null, ?string $selected = null)
    {
        $this->name = $name;
        $this->selected = request()->get($name, $selected ?? '');
        $this->period = request()->get('period', $period);
        $this->ranges = $ranges;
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
