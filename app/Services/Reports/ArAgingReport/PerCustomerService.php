<?php

namespace App\Services\Reports\ArAgingReport;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;

class PerCustomerService 
{

    public function defaultSort($customer)
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->sum('grand_total');
    }
    public function getEntry($customer)
    {
        $companyName = $customer->company_name ? trim($customer->company_name) : '';
        if ($companyName !== '') {
            return $companyName;
        } else {
            $fullName = $customer->first_name ? trim("{$customer->first_name} {$customer->last_name}") : '';

            return $fullName !== '' ? $fullName : null;
        }
    }

    public function getCurrent($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '>=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getOneThirty($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $reportDate->copy()->subDays(1))
            ->where('due_date', '>=', $reportDate->copy()->subDays(30))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getThirtySixty($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $reportDate->copy()->subDays(30))
            ->where('due_date', '>=', $reportDate->copy()->subDays(60))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getSixtyNinety($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $reportDate->copy()->subDays(60))
            ->where('due_date', '>=', $reportDate->copy()->subDays(90))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();

    }

    public function getOverNinety($customer): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        return $customer->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $reportDate->copy()->subDays(90))
                ->map(function ($item) use($reportDate) {
                    $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                    return $amount;
                })
                ->sum();
    }

    public function getGrandTotal($customer)
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        return $customer->invoices
            ->where('inv_date', '<=', $reportDate)
            ->map(function($item) use($reportDate) {
                $amount = $item->total - $item->histories
                    ->where('date', '<=', $reportDate)
                    ->pluck('pivot.amount')
                    ->sum();
                return $amount;
            })->sum();
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated, $reportDate = null)
    {
        $reportDate = $reportDate ?: date('Y-m-d');
        $sort = request()->get('sort', 'defaultSort');
        $direction = request()->get('direction', 'desc');

        $collection = $query->get();

        $filtered = $collection->filter(function ($customer) use ($reportDate) {
            $amount = $customer->invoices->sum('total') - $customer->invoices->sum('paid_amount') - $customer->taxOnHand;

            if ($amount > 0){
                return true;
            }
            else {
                return false;
            }
        });

        // Fetch data as a collection and sort
        $sorted = $filtered
            ->sort(function ($a, $b) use ($sort, $direction) {
                $method = method_exists($this, $sort) ? $sort : 'defaultSort';

                $valueA = $this->$method($a);
                $valueB = $this->$method($b);

                return $direction === 'asc'
                    ? $valueA <=> $valueB
                    : $valueB <=> $valueA;
            });

        $sorted = $sorted->map(function ($customer) use ($reportDate) {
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
        

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }


}