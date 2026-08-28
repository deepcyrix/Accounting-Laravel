<?php

namespace App\Services\Reports\PaymentListingReport;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;

class ConsolidatedService
{

    public function calculate(
        int $organization_id, 
        $allCategoryIds, 
        $validRanges,
        array $vouchers,
        $startDate,
        $endDate,
        $sort = null,
        $direction = 'asc'
    )
    {

        $payment_listings = [];
        $sum_payment_listings = [];

        // Pre-build the valid ranges condition
        $rangeConditions = function ($query) use ($startDate, $endDate) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
            $query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
        };

        $endOfRanges = [];
        foreach ($vouchers as $category) {
            $paymentRequestQuery = PaymentRequest::where('organization_id', $organization_id)
                ->with([$category => $rangeConditions])
                ->whereHas('latestStatus', function ($query_status) {
                    $query_status->whereIn('name', ['Approved', 'Closed']);
                })
                ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                })
                ->get()
                ;
            
            // Process each range
            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

                $payment_listings[$category][$range['end_date']] = $paymentRequestQuery->flatMap(function ($paymentRequest) use ($category, $timeStampStart, $timeStampEnd) {
                    return $paymentRequest
                        ->{$category}
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        // ->pluck('pivot.amount');
                        ->map(function ($voucher) {
                            $amount = $voucher->pivot->amount ?? 0;
                            $ewt = $voucher->ewt ?? 0;
                            return $amount - $ewt;
                        });
                })->sum();
            }
        }

        foreach($validRanges as $range){
            $totalCashVouchers = $payment_listings['cashVouchers'][$range['end_date']];
            $totalCheckVouchers = $payment_listings['checkVouchers'][$range['end_date']];
            $totalPettyCashVouchers = $payment_listings['pettyCashVouchers'][$range['end_date']];
            $totalTelexVouchers = $payment_listings['telexVouchers'][$range['end_date']];
            $totalDisbursementVouchers = $payment_listings['disbursementVouchers'][$range['end_date']];
            $sum_payment_listings[$range['end_date']] = $totalCashVouchers + 
                $totalCheckVouchers + 
                $totalPettyCashVouchers + 
                $totalTelexVouchers + 
                $totalDisbursementVouchers;

            array_push($endOfRanges, $range['end_date']);
        }
        $dateRanges = $endOfRanges;

        $vouchers = ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];
        $voucherOrder = $this->sortVoucherRows($vouchers, $payment_listings, $sort, $direction);

        return [
            'dateRanges' => $dateRanges,
            'payment_listings' => $payment_listings,
            'sum_payment_listings' => $sum_payment_listings,
            'voucherOrder' => $voucherOrder,
        ];
    }

    public function sortVoucherRows($vouchers, $payment_listings, $sort = null, $direction = 'asc')
    {
        if (! $sort) {
            return $vouchers;
        }

        $descending = $direction === 'desc';

        return collect($vouchers)
            ->sortBy(function ($voucher) use ($payment_listings, $sort) {
                return (float) ($payment_listings[$voucher][$sort] ?? 0);
            }, SORT_REGULAR, $descending)
            ->values()
            ->all();
    }
}