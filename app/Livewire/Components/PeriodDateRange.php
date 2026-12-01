<?php

namespace App\Livewire\Components;

use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

class PeriodDateRange extends Component
{
    public $label_name;

    public $name;

    public $start_date;

    public $end_date;

    public $value;

    public $table_type = 'livewire';

    public $periods = null;

    public function mount(
        $label_name = 'Date Range',
        $name = 'date_range',
        $start_date = '',
        $end_date = '',
        $value = '',
        $table_type = 'livewire',
        $periods = null
    ) {
        $this->label_name = $label_name;
        $this->name = $name;
        $this->start_date = $start_date ?: request($name.'_start', request('from', ''));
        $this->end_date = $end_date ?: request($name.'_end', request('to', ''));
        $this->table_type = $table_type;
        $this->periods = $periods;

        $this->value = $value ?: $this->formatDisplayDate($this->start_date, $this->end_date);
    }

    #[On('filterUpdated')]
    public function updateFromFilter($name, $value)
    {
        if ($name === $this->name.'_start') {
            $this->start_date = $value;
        }
        if ($name === $this->name.'_end') {
            $this->end_date = $value;
        }
        if ($name === $this->name) {
            $this->value = $value;
        }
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
            $this->dispatch('filterUpdated', name: $this->name.'_start', value: '');
            $this->dispatch('filterUpdated', name: $this->name.'_end', value: '');
            $this->dispatch('filterUpdated', name: $this->name, value: '');
        } else {
            $this->dispatch('filter-changed', name: $this->name.'_start', value: '');
            $this->dispatch('filter-changed', name: $this->name.'_end', value: '');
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
            case 'this_year_q1':
                $year = now()->year;

                return ['start' => Carbon::create($year, 1, 1)->format('Y-m-d'), 'end' => Carbon::create($year, 3, 31)->format('Y-m-d')];
            case 'this_year_q2':
                $year = now()->year;

                return ['start' => Carbon::create($year, 4, 1)->format('Y-m-d'), 'end' => Carbon::create($year, 6, 30)->format('Y-m-d')];
            case 'this_year_q3':
                $year = now()->year;

                return ['start' => Carbon::create($year, 7, 1)->format('Y-m-d'), 'end' => Carbon::create($year, 9, 30)->format('Y-m-d')];
            case 'this_year_q4':
                $year = now()->year;

                return ['start' => Carbon::create($year, 10, 1)->format('Y-m-d'), 'end' => Carbon::create($year, 12, 31)->format('Y-m-d')];
            default:
                return null;
        }
    }

    public function getPeriodOptionsProperty(): array
    {
        $default = [
            'today' => 'Today',
            'yesterday' => 'Yesterday',
            'this_week' => 'This Week',
            'last_week' => 'Last Week',
            'this_month' => 'This Month',
            'last_month' => 'Last Month',
            'this_quarter' => 'This Quarter',
            'last_quarter' => 'Last Quarter',
            'this_year' => 'This Year',
            'last_year' => 'Last Year',
        ];

        if (is_array($this->periods) && ! empty($this->periods)) {
            $filtered = [];
            foreach ($this->periods as $key => $label) {
                if (is_int($key)) {
                    $filtered[$label] = $default[$label] ?? ucfirst(str_replace('_', ' ', $label));
                } else {
                    $filtered[$key] = $label;
                }
            }

            return $filtered;
        }

        return $default;
    }

    private function formatDisplayDate($start, $end)
    {
        if (empty($start) || empty($end)) {
            return '';
        }
        try {
            return Carbon::parse($start)->format('m/d/Y').' - '.Carbon::parse($end)->format('m/d/Y');
        } catch (\Exception $e) {
            return '';
        }
    }

    private function validateDate($date)
    {
        if (empty($date)) {
            return false;
        }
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
            $this->dispatch('filterUpdated', name: $this->name.'_start', value: $this->start_date);
            $this->dispatch('filterUpdated', name: $this->name.'_end', value: $this->end_date);
            $this->dispatch('filterUpdated', name: $this->name, value: $this->value);
            $this->dispatch('dateRangeUpdated',
                name: $this->name,
                start: $this->start_date,
                end: $this->end_date,
                display: $this->value
            );
        } else {
            $this->dispatch('filter-changed', name: $this->name.'_start', value: $this->start_date);
            $this->dispatch('filter-changed', name: $this->name.'_end', value: $this->end_date);
            $this->dispatch('filter-changed', name: $this->name, value: $this->value);
        }
    }

    public function render()
    {
        return view('livewire.components.period-date-range');
    }
}
