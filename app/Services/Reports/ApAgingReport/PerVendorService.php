<?php

namespace App\Services\Reports\ApAgingReport;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;

class PerVendorService 
{

    public function defaultSort($vendor)
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->map(function ($item) use ($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }
    public function getEntry($vendor)
    {
        $companyName = $vendor->company_name ? trim($vendor->company_name) : '';
        if ($companyName !== '') {
            return $companyName;
        } else {
            $fullName = $vendor->first_name ? trim("{$vendor->first_name} {$vendor->last_name}") : '';

            return $fullName !== '' ? $fullName : null;
        }
    }

    public function getCurrent($vendor): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '>=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getOneThirty($vendor): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $reportDate->copy()->subDays(1))
            ->where('req_payment_date', '>=', $reportDate->copy()->subDays(30))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getThirtySixty($vendor): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $reportDate->copy()->subDays(30))
            ->where('req_payment_date', '>=', $reportDate->copy()->subDays(60))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getSixtyNinety($vendor): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $reportDate->copy()->subDays(60))
            ->where('req_payment_date', '>=', $reportDate->copy()->subDays(90))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();

    }

    public function getOverNinety($vendor): float|int
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $reportDate->copy()->subDays(90))
                ->map(function ($item) use($reportDate) {
                    $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                    return $amount;
                })
                ->sum();
    }

    public function getGrandTotal($vendor)
    {
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate)
            ->map(function($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })->sum();
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated)
    {
        $sort = request()->get('sort', 'defaultSort');
        $direction = request()->get('direction', 'desc');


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