<?php

namespace App\Services\Reports\ArAgingReport;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;

class DetailedService 
{

    public function defaultSort($invoice, Carbon $reportDate)
    {
        return null;
    }

    public function getEntry($invoice, Carbon $reportDate)
    {
        $customer = $invoice?->customer;

        return $customer?->entry;
    }

    public function getCurrent($invoice, Carbon $reportDate): float|int|null
    {
        $daysDifference = isPastDue($invoice->due_date, $reportDate->toDateString())
            ? daysPastDue($invoice->due_date, $reportDate->toDateString())
            : 0;

        return $daysDifference <= 0 ? $invoice->amount : null;
    }

    public function getOneThirty($invoice, Carbon $reportDate): float|int|null
    {
        $daysDifference = isPastDue($invoice->due_date, $reportDate->toDateString())
            ? daysPastDue($invoice->due_date, $reportDate->toDateString())
            : 0;

        return $daysDifference >= 1 && $daysDifference <= 30 ? $invoice->amount : null;
    }

    public function getThirtySixty($invoice, Carbon $reportDate): float|int|null
    {
        $daysDifference = isPastDue($invoice->due_date, $reportDate->toDateString())
            ? daysPastDue($invoice->due_date, $reportDate->toDateString())
            : 0;

        return $daysDifference > 30 && $daysDifference <= 60 ? $invoice->amount : null;
    }

    public function getSixtyNinety($invoice, Carbon $reportDate): float|int|null
    {
        $daysDifference = isPastDue($invoice->due_date, $reportDate->toDateString())
            ? daysPastDue($invoice->due_date, $reportDate->toDateString())
            : 0;

        return $daysDifference > 60 && $daysDifference <= 90 ? $invoice->amount : null;
    }

    public function getOverNinety($invoice, Carbon $reportDate): float|int|null
    {
        $daysDifference = isPastDue($invoice->due_date, $reportDate->toDateString())
            ? daysPastDue($invoice->due_date, $reportDate->toDateString())
            : 0;

        return $daysDifference > 90 ? $invoice->amount : null;
    }

    /**
     * Sort rows in-memory without running the query or bucket pipeline.
     */
    public function sortRows($rows, $sort, $direction, Carbon $reportDate)
    {
        $sort = in_array($sort, $this->sortKeys(), true) ? $sort : 'defaultSort';

        return $rows->sort(function ($a, $b) use ($sort, $direction, $reportDate) {
            $valueA = $this->sortValue($a, $sort, $reportDate);
            $valueB = $this->sortValue($b, $sort, $reportDate);

            if ($valueA === null && $valueB === null) return 0;
            if ($valueA === null) return 1;
            if ($valueB === null) return -1;

            $cmp = is_numeric($valueA) && is_numeric($valueB)
                ? $valueA <=> $valueB
                : strcasecmp((string) $valueA, (string) $valueB);

            return $direction === 'asc' ? $cmp : -$cmp;
        })->values();
    }

    protected function sortKeys(): array
    {
        return ['code', 'inv_date', 'project', 'total', 'due_date', 'ewt', 'getEntry',
                'getOutstandingAmount', 'getRemainingCashBalance', 'getDaysOutstanding',
                'getCurrent', 'getOneThirty', 'getThirtySixty', 'getSixtyNinety',
                'getOverNinety', 'getGrandTotal'];
    }

    protected function sortValue($invoice, $sort, Carbon $reportDate)
    {
        return match ($sort) {
            'code' => $invoice->code,
            'inv_date' => $invoice->inv_date,
            'project' => $invoice->project?->name,
            'total' => $invoice->adjusted_total,
            'due_date' => $invoice->due_date,
            'ewt' => $invoice->taxCred,
            'getEntry' => $this->getEntry($invoice, $reportDate),
            'getRemainingCashBalance' => $invoice->cash_balance,
            'getDaysOutstanding' => isPastDue($invoice->due_date, $reportDate->toDateString())
                ? daysPastDue($invoice->due_date, $reportDate->toDateString())
                : 0,
            'getOutstandingAmount' => $invoice->amount,
            'getCurrent' => $this->getCurrent($invoice, $reportDate),
            'getOneThirty' => $this->getOneThirty($invoice, $reportDate),
            'getThirtySixty' => $this->getThirtySixty($invoice, $reportDate),
            'getSixtyNinety' => $this->getSixtyNinety($invoice, $reportDate),
            'getOverNinety' => $this->getOverNinety($invoice, $reportDate),
            'getGrandTotal' => $invoice->amount,
            default => null,
        };
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated, $reportDate = null, $sort = 'defaultSort', $direction = 'asc')
    {
        $reportDate = $reportDate ? Carbon::parse($reportDate) : Carbon::now();

        $filtered = $query->get();

        $mapped = $filtered->map(function ($invoice) use($reportDate) {
            $status = $invoice->statusFlags
                ->where('name', 'Tax certificate on-hand')
                ->sortByDesc('id')   // make sure to get the latest one
                ->first();
            
            //Adjusted based on Debit Notes
            $invoice->adjusted_total = $invoice->total + $invoice->total_increase - $invoice->total_decrease;
            $invoice->amount = $invoice->adjusted_total - $invoice->paid_amount;
            $invoice->cash_balance = $invoice->amount - $invoice->ewt;
            $invoice->taxCred = $invoice->ewt;

            if ($status) {
                if ($status->date <= $reportDate) {
                    $invoice->taxCred -= $invoice->tax_on_hand;
                    $invoice->amount -= $invoice->tax_on_hand;
                }
            }
            

            return $invoice;
        });

        $mapped = $mapped
            ->filter(function($invoice) use($reportDate) {
                $unpaidAmount = $invoice->adjusted_total - $invoice->paid_amount - $invoice->tax_on_hand;
                if (abs($unpaidAmount) < 0.01) { // tolerance of 1 cent
                    $unpaidAmount = 0.0;
                }
                return $unpaidAmount > 0;
            });

        $sorted = $this->sortRows($mapped, $sort, $direction, $reportDate);

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }

}
