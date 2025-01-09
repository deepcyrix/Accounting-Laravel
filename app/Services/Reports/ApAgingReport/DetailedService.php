<?php

namespace App\Services\Reports\ApAgingReport;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;

class DetailedService 
{

    public function defaultSort($paymentRequest)
    {
        return $paymentRequest->request_date;
    }
    public function getCurrent($paymentRequest): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        $total = 0;
        if($reportDate){
            if($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date >= $reportDate->copy()){
                $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }
        return $total;
    }

    public function getOneThirty($paymentRequest): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        $total = 0;
        if($reportDate){
            if($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date < $reportDate->copy(1) && $paymentRequest->req_payment_date >= $reportDate->copy()->subDays(30)){
                $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }

        return $total;
    }

    public function getThirtySixty($paymentRequest): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        $total = 0;
        if($reportDate){
            if($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date < $reportDate->copy(30) && $paymentRequest->req_payment_date >= $reportDate->copy()->subDays(60)){
                $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }

        return $total;
    }

    public function getSixtyNinety($paymentRequest): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        $total = 0;
        if($reportDate){
            if($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date < $reportDate->copy(60) && $paymentRequest->req_payment_date >= $reportDate->copy()->subDays(90)){
                $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }

        return $total;

    }

    public function getOverNinety($paymentRequest): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        $total = 0;
        if($reportDate){
            if($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date < $reportDate->copy(90)){
                $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }
        
        return $total;
    }

    public function getGrandTotal($paymentRequest)
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        $total = 0;
        if($reportDate){
            if($paymentRequest->request_date <= $reportDate->copy()){
                $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            }
        }

        return $total;
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated)
    {
        $sort = request()->get('sort', 'defaultSort');
        $direction = request()->get('direction', 'asc');


        // Fetch data as a collection and sort
        $sorted = $query->get()
            ->sort(function ($a, $b) use ($sort, $direction) {
                $method = method_exists($this, $sort) ? $sort : 'defaultSort';

                $valueA = $this->$method($a);
                $valueB = $this->$method($b);

                return $direction === 'asc'
                    ? $valueA <=> $valueB
                    : $valueB <=> $valueA;
            });

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }

}