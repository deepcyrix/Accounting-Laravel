<?php

namespace App\Services\Reports\PaymentListingReport;

use App\Helpers\CollectionHelper;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Outflows\PaymentRequest;
use App\Models\Vendor;
use Carbon\Carbon;

class PerVendorService
{
    /**
     * Handles the Computations of this report
     * @return array
     */
    public function calculate(
        int $organization_id, 
        $allCategoryIds, 
        $validRanges,
        // array $vouchers,
        $vendor,
        $isPaginated = true
    )
    {
        $vendors = Vendor::select([
                'id',
                'code',
                'organization_id',
                'first_name',
                'last_name',
                'company_name'
            ])
            ->where('organization_id', $organization_id)
            ->whereHas('paymentRequests', function($query) use($allCategoryIds){
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            })
            ->get();

        
        $paymentRequests = collect();
        $payment_listings = [];

        foreach ($vendor->paymentRequests as $paymentRequest) {
            $payment_listings[$paymentRequest->code] = [];

            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();
                
                $amounts = $paymentRequest->relatedVoucher()
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    // ->pluck('pivot.amount');
                    ->map(function ($voucher) {
                        $amount = $voucher->pivot->amount ?? 0;
                        $ewt = $voucher->ewt ?? 0;
                        return $amount - $ewt;
                    });
            
                if ($amounts->sum() > 0) {
                    $payment_listings[$paymentRequest->code][$range['end_date']] = $amounts->sum();
                    

                    if ($isPaginated == false) {
                        $paymentRequest->date_range = $range['end_date'];
                        $paymentRequest->collection_amount =  $amounts->sum();
                        $paymentRequest->vendor_name = $vendor->entry ?? null;
                        $paymentRequest->vendor_code = $vendor->code ?? null;

                        $paymentRequests->push($paymentRequest);
                    }
                    else{
                        $paymentRequests->push($paymentRequest);
                    }
                }
            }
            
        }
        
        $totalPaymentRequest = [];
        // Paginate results
        foreach ($validRanges as $range) {
            $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();

            $totalPaymentRequest[$range['end_date']] = $paymentRequests
                ->flatMap(fn($paymentRequest) => 
                    // dd($paymentRequest)
                    $paymentRequest->relatedVoucher()
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        // ->pluck('pivot.amount')
                        ->map(function ($voucher) {
                            $amount = $voucher->pivot->amount ?? 0;
                            $ewt = $voucher->ewt ?? 0;
                            return $amount - $ewt;
                        })
                )->sum();
        }
        if ($isPaginated == true) {
            $paymentRequests = CollectionHelper::paginate($paymentRequests, 25);
        }
            
        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);
        
        return [
            'dateRanges' => $dateRanges,
            'paymentRequests' => $paymentRequests,
            'payment_listings' => $payment_listings,
            'vendors' => $vendors,
            'totalPaymentRequest' => $totalPaymentRequest,
        ];
    }

}