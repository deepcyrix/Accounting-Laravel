<?php

namespace App\Services\Reports\CollectionSummary;

use Illuminate\Support\Collection;

class InvoiceRowSorter
{
    private const SORTABLE_COLUMNS = [
        'code',
        'collection_date',
        'inv_date',
        'customer',
        'project',
        'collection_amount',
    ];

    public function sort(Collection $rows, string $sort = 'collection_date', string $direction = 'asc'): Collection
    {
        $sort = in_array($sort, self::SORTABLE_COLUMNS, true) ? $sort : 'collection_date';
        $direction = $direction === 'desc' ? 'desc' : 'asc';

        return $rows->sort(function ($rowA, $rowB) use ($sort, $direction) {
            $valueA = $this->valueFor($rowA, $sort);
            $valueB = $this->valueFor($rowB, $sort);

            if ($valueA === null && $valueB === null) {
                return 0;
            }

            if ($valueA === null) {
                return 1;
            }

            if ($valueB === null) {
                return -1;
            }

            $comparison = is_numeric($valueA) && is_numeric($valueB)
                ? $valueA <=> $valueB
                : strcasecmp((string) $valueA, (string) $valueB);

            return $direction === 'desc' ? -$comparison : $comparison;
        })->values();
    }

    private function valueFor(array $row, string $sort): mixed
    {
        return match ($sort) {
            'code' => $row['invoice']->code,
            'inv_date' => $row['invoice']->inv_date,
            'customer' => $row['invoice']->customer?->entry,
            'project' => $row['invoice']->project?->name,
            'collection_amount' => $row['collection_amount'],
            default => $row['collection_date'],
        };
    }
}
