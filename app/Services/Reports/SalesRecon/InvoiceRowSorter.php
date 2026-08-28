<?php

namespace App\Services\Reports\SalesRecon;

use Illuminate\Support\Collection;

class InvoiceRowSorter
{
    private const SORTABLE_COLUMNS = [
        'code', 'status', 'customer', 'project', 'inv_date', 'due_date',
        'ewt', 'vat', 'balance', 'subtotal_sales', 'debit_notes', 'ptd',
        'getGrandTotal',
    ];

    private const STATUS_ORDER = [
        'Draft' => 0,
        'For Review' => 1,
        'For Approval' => 2,
        'Approved' => 3,
        'Sent to client' => 4,
        'Partially collected' => 5,
        'Fully collected' => 6,
        'Tax certificate receivable' => 7,
        'Tax certificate on-hand' => 8,
    ];

    public function sort(Collection $invoices, string $sort = 'inv_date', string $direction = 'asc'): Collection
    {
        $sort = in_array($sort, self::SORTABLE_COLUMNS, true) ? $sort : 'inv_date';
        $direction = $direction === 'desc' ? 'desc' : 'asc';

        return $invoices->sort(function ($a, $b) use ($sort, $direction) {
            $valueA = $this->valueFor($a, $sort);
            $valueB = $this->valueFor($b, $sort);

            if ($valueA === null && $valueB === null) return 0;
            if ($valueA === null) return 1;
            if ($valueB === null) return -1;


            if ($sort === 'status') {
                $orderA = self::STATUS_ORDER[$valueA] ?? 5;
                $orderB = self::STATUS_ORDER[$valueB] ?? 5;
                $comparison = $orderA <=> $orderB;
            } else {
                $comparison = is_numeric($valueA) && is_numeric($valueB)
                    ? $valueA <=> $valueB
                    : strcasecmp((string) $valueA, (string) $valueB);
            }

            return $direction === 'desc' ? -$comparison : $comparison;
        })->values();
    }

    private function statusName($invoice): ?string
    {
        if (property_exists($invoice, 'currentStatus') && $invoice->currentStatus instanceof \Closure) {
            return ($invoice->currentStatus)()?->name;
        }

        return $invoice->currentStatus()?->name;
    }

    private function valueFor($invoice, string $sort): mixed
    {
        if ($invoice->tax_code_id && $sort === 'status' && $this->statusName($invoice) === 'Fully collected') {
            return 'Tax certificate receivable';
        }
        return match ($sort) {
            'code' => $invoice->code,
            'status' => $this->statusName($invoice),
            'customer' => $invoice->customer?->entry,
            'project' => $invoice->project?->name,
            'inv_date' => $invoice->inv_date,
            'due_date' => $invoice->due_date,
            'ewt' => $invoice->ewt,
            'vat' => $invoice->vat,
            'balance' => $invoice->balance,
            'subtotal_sales' => $invoice->subtotal_sales,
            'debit_notes' => $invoice->debit_compute ?? 0,
            'ptd' => $invoice->ptd,
            'getGrandTotal' => $invoice->adjusted_total ?? 0,
            default => $invoice->inv_date,
        };
    }
}
