<?php

namespace App\Livewire\Reports\RollingCashFlow\Concerns;

use App\Helpers\CollectionHelper;
use Illuminate\Support\Collection;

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
            return $records instanceof Collection
                ? $records
                : collect($records);
        }

        $direction = $this->sortDirection;

        return collect($records)
            ->sort(function ($a, $b) use ($direction) {
                $valueA = $this->sortValue($a, $this->sortBy);
                $valueB = $this->sortValue($b, $this->sortBy);
                $comparison = CollectionHelper::compareValues($valueA, $valueB);

                return $direction === 'desc' ? -$comparison : $comparison;
            })
            ->values();
    }

    abstract public function sortValue($record, $column);
}
