<?php

namespace App\Services\Reports\PaymentListingReport;

use App\Helpers\CollectionHelper;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;

class DetailedService
{

    /**
     * Handles the Computations of this report
     * @return array
     */
    public function calculate(
        int $organization_id, 
        $allCategoryIds, 
        $validRanges,
        array $vouchers,
        $startDate,
        $endDate,
        $isPaginated = true,
        $sort = 'code',
        $direction = 'asc'
    )
    {
        $payment_listings = [];
        $paymentRequests = collect();  // Initialize the paymentRequests collection

        // Iterate over selected voucher types
        foreach ($vouchers as $voucherType) {
            $paymentRequests = $paymentRequests->merge(
                PaymentRequest::where('organization_id', $organization_id)
                    ->with([
                        'checkVouchers',
                        'cashVouchers',
                        'pettyCashVouchers',
                        'telexVouchers',
                        'disbursementVouchers',
                    ])
                    ->whereHas($voucherType, function ($query) use ($startDate, $endDate) {
                        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
                        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
                        $query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
                    })
                    ->withSum([
                        'checkVouchers as total_check_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'check_voucher_payment_request.amount')
                    ->withSum([
                        'cashVouchers as total_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'cash_voucher_payment_request.amount')
                    ->withSum([
                        'pettyCashVouchers as total_petty_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_petty_cash_voucher.amount')
                    ->withSum([
                        'telexVouchers as total_telex_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_telex_voucher.amount')
                    ->withSum([
                        'disbursementVouchers as total_disbursement_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_voucher.amount')
                    ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    })
                    ->get()
                    ->map(function ($paymentRequest) use($validRanges) {

                        $types = [
                            'total_check_vouchers' => 'checkVouchers',
                            'total_cash_vouchers' => 'cashVouchers',
                            'total_petty_cash_vouchers' => 'pettyCashVouchers',
                            'total_telex_vouchers' => 'telexVouchers',
                            'total_disbursement_vouchers' => 'disbursementVouchers',
                        ];

                        foreach($types as $key => $type)
                        {
                            $paymentRequest->$key = $paymentRequest->{$type}
                                ->sum(fn($voucher) => ($voucher->pivot->amount ?? 0) - ($voucher->ewt ?? 0));
                        }

                        return $paymentRequest;
                    })
            );
        }

        $allPaymentRequests = $paymentRequests;
        $totalPaymentRequest = [];
        foreach($validRanges as $range) {
            $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();

            $totalPaymentRequest[$range['end_date']] = $paymentRequests
                ->flatMap(fn($paymentRequest) => 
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

        $payment_listings = [];
        foreach($allPaymentRequests as $paymentRequest)
        {
            $payment_listings[$paymentRequest->code] = [];
            foreach($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

                $amounts = $paymentRequest->relatedVoucher()
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    // ->pluck('pivot.amount');
                    ->map(function ($voucher) {
                        $amount = $voucher->pivot->amount ?? 0;
                        $ewt = $voucher->ewt ?? 0;
                        return $amount - $ewt;
                    });

                $payment_listings[$paymentRequest->code][$range['end_date']] = $amounts->sum();
            }
        }

        $paymentRequests = $this->sortPaymentRequests($allPaymentRequests, $payment_listings, $sort, $direction);

        if ($isPaginated) {
            $paymentRequests = CollectionHelper::paginate($paymentRequests, 25);
        }

        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return [
            'dateRanges' => $dateRanges,
            'payment_listings' => $payment_listings,
            'paymentRequests' => $paymentRequests,
            'totalPaymentRequest' => $totalPaymentRequest,
            'allPaymentRequests' => $allPaymentRequests,
        ];
    }

    protected function sortPaymentRequests($paymentRequests, $payment_listings, $sort, $direction)
    {
        if ($sort === null) {
            return $paymentRequests->values();
        }

        $descending = $direction === 'desc';

        return $paymentRequests
            ->sortBy(function ($paymentRequest) use ($sort, $payment_listings) {
                switch ($sort) {
                    case 'code':
                        return strtolower($paymentRequest->code);
                    case 'request_date':
                        return $paymentRequest->request_date;
                    case 'vendor':
                        return strtolower($paymentRequest->payee?->entry ?? '');
                    case 'req_payment_date':
                        return $paymentRequest->req_payment_date;
                    case 'total':
                        return (float) (($paymentRequest->total_check_vouchers ?? 0)
                            + ($paymentRequest->total_cash_vouchers ?? 0)
                            + ($paymentRequest->total_petty_cash_vouchers ?? 0)
                            + ($paymentRequest->total_telex_vouchers ?? 0)
                            + ($paymentRequest->total_disbursement_vouchers ?? 0));
                    default:
                        return (float) ($payment_listings[$paymentRequest->code][$sort] ?? 0);
                }
            }, SORT_REGULAR, $descending)
            ->values();
    }
}