<?php

namespace App\Services\Reports\ArAgingReport;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;

class DetailedService 
{

    public function defaultSort($invoice)
    {
        return null;
    }

    public function getEntry($invoice)
    {
        $customer = $invoice?->customer;

        return $customer?->entry;
    }

    public function getOutstandingAmount($invoice)
    {
        $amount = $invoice->total - $invoice->paid_amount;

        return $amount;
    }

    public function getCurrent($invoice): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        $total = 0;
        if($reportDate){
            if($invoice->inv_date <= $reportDate->copy() && $invoice->due_date >= $reportDate->copy()){
                $total = $invoice->total -  $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }
        return $total;
    }

    public function getOneThirty($invoice): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        $total = 0;
        if($reportDate){
            if($invoice->inv_date <= $reportDate->copy() && $invoice->due_date < $reportDate->copy(1) && $invoice->due_date >= $reportDate->copy()->subDays(30)){
                $total = $invoice->total -  $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }

        return $total;
    }

    public function getThirtySixty($invoice): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        $total = 0;
        if($reportDate){
            if($invoice->inv_date <= $reportDate->copy() && $invoice->due_date < $reportDate->copy(30) && $invoice->due_date >= $reportDate->copy()->subDays(60)){
                $total = $invoice->total -  $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }

        return $total;
    }

    public function getSixtyNinety($invoice): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        $total = 0;
        if($reportDate){
            if($invoice->inv_date <= $reportDate->copy() && $invoice->due_date < $reportDate->copy(60) && $invoice->due_date >= $reportDate->copy()->subDays(90)){
                $total = $invoice->total -  $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }

        return $total;

    }

    public function getOverNinety($invoice): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        $total = 0;
        if($reportDate){
            if($invoice->inv_date <= $reportDate->copy() && $invoice->due_date < $reportDate->copy(90)){
                $total = $invoice->total -  $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }
        
        return $total;
    }

    public function getGrandTotal($invoice)
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        $total = 0;
        if($reportDate){
            if($invoice->inv_date <= $reportDate->copy()){
                $total = $invoice->total -  $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }

        return $total;
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated, $reportDate = null)
    {
        $reportDate = $reportDate ?: date('Y-m-d');
        $sort = request()->get('sort', 'defaultSort');
        $direction = request()->get('direction', 'asc');


        $filtered = $query->get();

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

        $sorted = $sorted
            ->map(function ($invoice) use($reportDate) {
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
            })
            ->filter(function($invoice) use($reportDate) {
                $unpaidAmount = $invoice->adjusted_total - $invoice->paid_amount - $invoice->tax_on_hand;
                if (abs($unpaidAmount) < 0.01) { // tolerance of 1 cent
                    $unpaidAmount = 0.0;
                }
                return $unpaidAmount > 0;
            });

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }

}