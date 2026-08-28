<?php

namespace App\Livewire\Reports\RollingCashFlow\Concerns;

trait SortsScheduleRecords
{
    public $sortDirection = 'asc';

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function updatedSortDirection()
    {
        $this->resetPage();
    }

    public function applySort($records)
    {
        if (! $this->sortBy) {
            return $records instanceof \Illuminate\Support\Collection
                ? $records
                : collect($records);
        }

        return collect($records)
            ->sortBy(
                fn ($record) => $this->sortValue($record, $this->sortBy),
                SORT_REGULAR,
                $this->sortDirection === 'desc'
            )
            ->values();
    }

    abstract public function sortValue($record, $column);
}
