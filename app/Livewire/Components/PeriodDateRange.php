<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use Carbon\Carbon;

class PeriodDateRange extends Component
{
    public $label_name;
    public $name;
    public $start_date;
    public $end_date;
    public $value;
    public $table_type = 'livewire';

    public function mount(
        $label_name = "Date Range",
        $name = 'date_range',
        $start_date = '',
        $end_date = '',
        $value = '',
        $table_type = 'livewire'
    ) {
        $this->label_name = $label_name;
        $this->name       = $name;
        $this->start_date = $start_date ?: request($name . '_start', '');
        $this->end_date   = $end_date   ?: request($name . '_end',   '');
        $this->table_type = $table_type;

        $this->value = $value ?: $this->formatDisplayDate($this->start_date, $this->end_date);
    }

    #[On('filterUpdated')]
    public function updateFromFilter($name, $value)
    {
        if ($name === $this->name . '_start') $this->start_date = $value;
        if ($name === $this->name . '_end') $this->end_date = $value;
        if ($name === $this->name) $this->value = $value;
    }

    /**
     * Called by Alpine via $wire.updateDateRange(start, end)
     */
    public function updateDateRange($start, $end)
    {
        if ($this->validateDate($start) && $this->validateDate($end)) {
            $this->start_date = $start;
            $this->end_date = $end;
            $this->value = $this->formatDisplayDate($start, $end);
            $this->emitEvents();
        }
    }

    /**
     * Called by Alpine via $wire.setStartDate(rawDate)
     */
    public function setStartDate(string $rawDate): void
    {
        $this->start_date = $rawDate;
        if ($this->validateDate($rawDate) && $this->validateDate($this->end_date)) {
            $this->value = $this->formatDisplayDate($this->start_date, $this->end_date);
            $this->emitEvents();
        }
    }

    /**
     * Called by Alpine via $wire.setEndDate(rawDate)
     */
    public function setEndDate(string $rawDate): void
    {
        $this->end_date = $rawDate;
        if ($this->validateDate($this->start_date) && $this->validateDate($rawDate)) {
            $this->value = $this->formatDisplayDate($this->start_date, $this->end_date);
            $this->emitEvents();
        }
    }

    public function clear()
    {
        $this->start_date = '';
        $this->end_date = '';
        $this->value = '';
        $this->emitClearEvents();
    }

    private function emitClearEvents(): void
    {
        if ($this->table_type === 'livewire') {
            $this->dispatch('filterUpdated', name: $this->name . '_start', value: '');
            $this->dispatch('filterUpdated', name: $this->name . '_end', value: '');
            $this->dispatch('filterUpdated', name: $this->name, value: '');
        } else {
            $this->dispatch('filter-changed', name: $this->name . '_start', value: '');
            $this->dispatch('filter-changed', name: $this->name . '_end', value: '');
            $this->dispatch('filter-changed', name: $this->name, value: '');
        }

        $this->dispatch('dateRangeCleared');
    }

    public function resetToToday()
    {
        $today = now()->format('Y-m-d');
        $this->updateDateRange($today, $today);
    }

    public function setPeriod($period)
    {
        $dates = $this->calculatePeriodDates($period);
        if ($dates) {
            $this->updateDateRange($dates['start'], $dates['end']);
        }
    }

    private function calculatePeriodDates($period)
    {
        $today = now();
        switch ($period) {
            case 'today':
                return ['start' => $today->format('Y-m-d'), 'end' => $today->format('Y-m-d')];
            case 'yesterday':
                $yesterday = now()->subDay();
                return ['start' => $yesterday->format('Y-m-d'), 'end' => $yesterday->format('Y-m-d')];
            case 'this_week':
                return ['start' => $today->startOfWeek()->format('Y-m-d'), 'end' => $today->endOfWeek()->format('Y-m-d')];
            case 'last_week':
                $lastWeek = now()->subWeek();
                return ['start' => $lastWeek->startOfWeek()->format('Y-m-d'), 'end' => $lastWeek->endOfWeek()->format('Y-m-d')];
            case 'this_month':
                return ['start' => $today->startOfMonth()->format('Y-m-d'), 'end' => $today->endOfMonth()->format('Y-m-d')];
            case 'last_month':
                $lastMonth = now()->subMonth();
                return ['start' => $lastMonth->startOfMonth()->format('Y-m-d'), 'end' => $lastMonth->endOfMonth()->format('Y-m-d')];
            case 'this_quarter':
                return ['start' => $today->startOfQuarter()->format('Y-m-d'), 'end' => $today->endOfQuarter()->format('Y-m-d')];
            case 'last_quarter':
                $lastQuarter = now()->subQuarter();
                return ['start' => $lastQuarter->startOfQuarter()->format('Y-m-d'), 'end' => $lastQuarter->endOfQuarter()->format('Y-m-d')];
            case 'this_year':
                return ['start' => $today->startOfYear()->format('Y-m-d'), 'end' => $today->endOfYear()->format('Y-m-d')];
            case 'last_year':
                $lastYear = now()->subYear();
                return ['start' => $lastYear->startOfYear()->format('Y-m-d'), 'end' => $lastYear->endOfYear()->format('Y-m-d')];
            default:
                return null;
        }
    }

    private function formatDisplayDate($start, $end)
    {
        if (empty($start) || empty($end)) return '';
        try {
            return Carbon::parse($start)->format('m/d/Y') . ' - ' . Carbon::parse($end)->format('m/d/Y');
        } catch (\Exception $e) {
            return '';
        }
    }

    private function validateDate($date)
    {
        if (empty($date)) return false;
        try {
            Carbon::parse($date);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function emitEvents()
    {
        if ($this->table_type === 'livewire') {
            $this->dispatch('filterUpdated', name: $this->name . '_start', value: $this->start_date);
            $this->dispatch('filterUpdated', name: $this->name . '_end', value: $this->end_date);
            $this->dispatch('filterUpdated', name: $this->name, value: $this->value);
            $this->dispatch('dateRangeUpdated',
                name: $this->name,
                start: $this->start_date,
                end: $this->end_date,
                display: $this->value
            );
        } else {
            $this->dispatch('filter-changed', name: $this->name . '_start', value: $this->start_date);
            $this->dispatch('filter-changed', name: $this->name . '_end', value: $this->end_date);
            $this->dispatch('filter-changed', name: $this->name, value: $this->value);
        }
    }

    public function render()
    {
        return view('livewire.components.period-date-range');
    }
}
