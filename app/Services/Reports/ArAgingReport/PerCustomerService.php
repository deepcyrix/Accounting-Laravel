<?php

namespace App\Services\Reports\ArAgingReport;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;

class PerCustomerService 
{

    public function defaultSort($customer, Carbon $reportDate)
    {
        return $this->getGrandTotal($customer, $reportDate);
    }
    public function getEntry($customer, Carbon $reportDate)
    {
        $companyName = $customer->company_name ? trim($customer->company_name) : '';
        if ($companyName !== '') {
            return $companyName;
        } else {
            $fullName = $customer->first_name ? trim("{$customer->first_name} {$customer->last_name}") : '';

            return $fullName !== '' ? $fullName : null;
        }
    }

    public function getCurrent($customer, Carbon $reportDate): float|int|null
    {
        $v = $customer->adjusted_currentx - $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '>=', $reportDate->copy())
            ->sum('paid_amount');

        return $v > 0 ? $v : null;
    }

    public function getOneThirty($customer, Carbon $reportDate): float|int|null
    {
        $v = $customer->adjusted_days30 - $customer->invoices
            ->where('due_date', '<=', $reportDate->copy()->subDays(1))
            ->where('due_date', '>=', $reportDate->copy()->subDays(30))
            ->sum('paid_amount');

        return $v > 0 ? $v : null;
    }

    public function getThirtySixty($customer, Carbon $reportDate): float|int|null
    {
        $v = $customer->adjusted_days60 - $customer->invoices
            ->where('due_date', '<', $reportDate->copy()->subDays(30))
            ->where('due_date', '>=', $reportDate->copy()->subDays(60))
            ->sum('paid_amount');

        return $v > 0 ? $v : null;
    }

    public function getSixtyNinety($customer, Carbon $reportDate): float|int|null
    {
        $v = $customer->adjusted_days90 - $customer->invoices
            ->where('due_date', '<', $reportDate->copy()->subDays(60))
            ->where('due_date', '>=', $reportDate->copy()->subDays(90))
            ->sum('paid_amount');

        return $v > 0 ? $v : null;
    }

    public function getOverNinety($customer, Carbon $reportDate): float|int|null
    {
        $v = $customer->adjusted_over90 - $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $reportDate->copy()->subDays(90))
            ->sum('paid_amount');

        return $v > 0 ? $v : null;
    }

    public function getGrandTotal($customer, Carbon $reportDate)
    {
        return $customer->adjusted_grandTotal - $customer->invoices->sum('paid_amount');
    }

    /**
     * Handle sorting and pagination.
     */
    /**
     * Sort rows in-memory without running the query or bucket pipeline.
     */
    public function sortRows($rows, $sort, $direction, Carbon $reportDate)
    {
        $sort = method_exists($this, $sort) ? $sort : 'defaultSort';

        return $rows->sort(function ($a, $b) use ($sort, $direction, $reportDate) {
            $valueA = $this->$sort($a, $reportDate);
            $valueB = $this->$sort($b, $reportDate);

            if ($valueA === null && $valueB === null) return 0;
            if ($valueA === null) return 1;
            if ($valueB === null) return -1;

            $cmp = is_numeric($valueA) && is_numeric($valueB)
                ? $valueA <=> $valueB
                : strcasecmp((string) $valueA, (string) $valueB);

            return $direction === 'asc' ? $cmp : -$cmp;
        })->values();
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated, $reportDate = null, $sort = 'defaultSort', $direction = 'desc')
    {
        $reportDate = $reportDate ? Carbon::parse($reportDate) : Carbon::now();

        $collection = $query->get();

        $filtered = $collection->filter(function ($customer) use ($reportDate) {
            $amount = $customer->invoices->sum('total') - $customer->invoices->sum('paid_amount') - $customer->taxOnHand;
            return $amount > 0;
        });

        $mapped = $filtered->map(function ($customer) use ($reportDate) {
            // $invoices = $customer->invoices;
            $invoices = $customer->invoices->map(function ($invoice) use ($reportDate) {
                $status = $invoice->statusFlags
                    ->where('name', 'Tax certificate on-hand')
                    ->sortByDesc('id')
                    ->first();

                // $query->where('name', 'Tax certificate on-hand')
                //     ->where('date', '<=', $reportDate);

                $invoice->tax_on_hand = 0;
                if ($status && $status->date <= $reportDate) {
                    $invoice->tax_on_hand = $invoice->ewt;
                }

                return $invoice;
            });


            // Define aging buckets with their filter conditions
            $buckets = [
                'currentx' => fn($inv) => $inv->inv_date <= $reportDate && $inv->due_date >= $reportDate,
                'days30' => fn($inv) => $inv->due_date <= $reportDate->copy()->subDays(1) &&
                                        $inv->due_date >= $reportDate->copy()->subDays(30),
                'days60' => fn($inv) => $inv->due_date < $reportDate->copy()->subDays(30) &&
                                        $inv->due_date >= $reportDate->copy()->subDays(60),
                'days90' => fn($inv) => $inv->due_date < $reportDate->copy()->subDays(60) &&
                                        $inv->due_date >= $reportDate->copy()->subDays(90),
                'over90' => fn($inv) => $inv->inv_date <= $reportDate &&
                                        $inv->due_date < $reportDate->copy()->subDays(90),
            ];

            // Loop through each bucket and compute adjusted values
            foreach ($buckets as $bucket => $filterCallback) {
                $filtered = $invoices->filter($filterCallback);

                $increase = $filtered->sum('total_increase');
                $decrease = $filtered->sum('total_decrease');
                $taxOnHand = $filtered->sum('tax_on_hand');
                $customer->{"adjusted_$bucket"} = ($customer->$bucket + $increase - $decrease) - $taxOnHand;
            }

            // Grand total (no filter needed)
            $invoice_increase = $invoices->sum('total_increase');
            $invoice_decrease = $invoices->sum('total_decrease');
            $invoice_taxOnHand = $invoices->sum('tax_on_hand');
            $customer->adjusted_grandTotal = ($customer->grandTotal + $invoice_increase - $invoice_decrease) - $invoice_taxOnHand;

            return $customer;
        });

        $sorted = $this->sortRows($mapped, $sort, $direction, $reportDate);

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }


}