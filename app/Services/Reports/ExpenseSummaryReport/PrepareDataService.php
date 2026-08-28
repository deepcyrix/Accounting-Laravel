<?php

namespace App\Services\Reports\ExpenseSummaryReport;

use App\Helpers\CollectionHelper;
use App\Models\Outflows\PaymentRequest;
use App\Models\Vendor;
use Carbon\Carbon;

class PrepareDataService
{

    public function calculatePerPeriod(int $organization_id)
    {
        $payment_requests = PaymentRequest::where('organization_id', $organization_id)
            // ->whereBetween('req_payment_date', [$startDate, $endDate])
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['Approved', 'Closed']);
            })
            ->with([
                'checkVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'cashVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'pettyCashVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'telexVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'disbursementVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
            ])
            ->get(['id', 'total_amt', 'req_payment_date']);

        // $groupedValues = $payment_requests->groupBy(function ($payment) {
        //     return Carbon::parse($payment->req_payment_date)->format('Y-F');
        // })->map(function ($group) {
        //     return $group->sum(function ($payment) {
        //         return
        //             $payment->checkVouchers->sum('pivot.amount') +
        //             $payment->cashVouchers->sum('pivot.amount') +
        //             $payment->pettyCashVouchers->sum('pivot.amount') +
        //             $payment->telexVouchers->sum('pivot.amount') +
        //             $payment->disbursementVouchers->sum('pivot.amount');
        //     });
        // });

        // $yearlyTotals = $payment_requests->groupBy(function ($payment) {
        //     return Carbon::parse($payment->req_payment_date)->format('Y');
        // })->map(function ($group) {
        //     return $group->sum(function ($payment) {
        //         return
        //             $payment->checkVouchers->sum('pivot.amount') +
        //             $payment->cashVouchers->sum('pivot.amount') +
        //             $payment->pettyCashVouchers->sum('pivot.amount') +
        //             $payment->telexVouchers->sum('pivot.amount') +
        //             $payment->disbursementVouchers->sum('pivot.amount');
        //     });
        // });

        $groupedValues = collect();

        foreach ($payment_requests as $payment) {
            foreach (['checkVouchers', 'cashVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'] as $relation) {
                foreach ($payment->$relation as $voucher) {
                    $monthKey = Carbon::parse($voucher->date)->format('Y-F');
                    $groupedValues[$monthKey] = ($groupedValues[$monthKey] ?? 0) + ($voucher->pivot->amount - $voucher->ewt);
                }
            }
        }

        $yearlyTotals = collect();

        foreach ($payment_requests as $payment) {
            foreach (['checkVouchers', 'cashVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'] as $relation) {
                foreach ($payment->$relation as $voucher) {
                    $yearKey = Carbon::parse($voucher->date)->format('Y');
                    $yearlyTotals[$yearKey] = ($yearlyTotals[$yearKey] ?? 0) + ($voucher->pivot->amount - $voucher->ewt);
                }
            }
        }

        return [
            'groupedValues' => $groupedValues,
            'yearlyTotals' => $yearlyTotals,
        ];
    }

    public function sortMonths($months, $groupedValues, $sort = null, $direction = 'asc')
    {
        if (! $sort) {
            return $months;
        }

        $descending = $direction === 'desc';

        return $months->sortBy(function ($month) use ($groupedValues, $sort) {
            return (float) ($groupedValues["$sort-$month"] ?? 0);
        }, SORT_REGULAR, $descending)->values();
    }

    public function calculatePerVendor(int $organization_id, $isPaginated = false, $startDate = null, $sort = null, $direction = null)
    {
        $vendors = Vendor::where('organization_id', $organization_id)
            ->get(['id', 'code', 'first_name', 'last_name', 'company_name']);
            // ->sortBy(function ($vendor) {
            //     return strtolower($vendor->entry); // sort by custom accessor
            // })
            // ->values();

        $payment_requests = PaymentRequest::where('organization_id', $organization_id)
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['Approved', 'Closed']);
            })
            ->with([
                'checkVouchers' => function ($query) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'cashVouchers' => function ($query) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'pettyCashVouchers' => function ($query) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'telexVouchers' => function ($query) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'disbursementVouchers' => function ($query) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
            ])
            ->get(['id', 'payee_id']);

        $totalsByVendorYear = [];

        foreach ($payment_requests as $payment) {
            foreach (['checkVouchers', 'cashVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'] as $relation) {
                foreach ($payment->$relation as $voucher) {
                    $vendorId = $payment->payee_id; 
                    $yearKey = Carbon::parse($voucher->date)->format('Y');

                    $totalsByVendorYear[$vendorId][$yearKey] = 
                        ($totalsByVendorYear[$vendorId][$yearKey] ?? 0) + ($voucher->pivot->amount - $voucher->ewt);
                }
            }
        }

        // Sorted out to highest amount by the selected year
        $firstPeriodKey = Carbon::parse($startDate)->format('Y');

        $vendors = $this->sortVendors($vendors, $totalsByVendorYear, $sort, $direction, $firstPeriodKey);

        $paginate_vendors = $vendors;
        if ($isPaginated) {
            $paginate_vendors = CollectionHelper::paginate($vendors, 25);
        }

        return [
            'vendors' => $vendors,
            'totalsByVendorYear' => $totalsByVendorYear,
            'paginate_vendors' => $paginate_vendors,
        ];

    }

    protected function sortVendors($vendors, $totalsByVendorYear, $sort, $direction, $firstPeriodKey)
    {
        $effectiveSort = $sort ?: $firstPeriodKey;
        $effectiveDirection = $direction ?: ($sort === null ? 'desc' : 'asc');

        if ($effectiveSort === 'vendor') {
            return $vendors
                ->sortBy(function ($vendor) {
                    return strtolower($vendor->entry);
                }, SORT_REGULAR, $effectiveDirection === 'desc')
                ->values();
        }

        return $vendors
            ->sortBy(function ($vendor) use ($totalsByVendorYear, $effectiveSort) {
                return (float) ($totalsByVendorYear[$vendor->id][$effectiveSort] ?? 0);
            }, SORT_REGULAR, $effectiveDirection === 'desc')
            ->values();
    }

    public static function calculateByCategory(int $organization_id, $categories, $periods)
    {

        $payment_requests = PaymentRequest::where('organization_id', $organization_id)
            // ->whereBetween('req_payment_date', [$startDate, $endDate])
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['Approved', 'Closed']);
            })
            ->with([
                'checkVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'cashVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'pettyCashVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'telexVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
                'disbursementVouchers' => function($query) {
                    $query->whereHas('latestStatus', function ($query_status){
                        $query_status->whereIn('name', ['approved', 'uploaded']);
                    });
                },
            ])
            ->get(['id', 'total_amt', 'req_payment_date']);

        $totalsByCategoryYear = [];
        $grandTotalPerYear = [];

        foreach ($categories as $category) {
            // get this category + all its descendants
            $categoryIds = $category->descendants->pluck('id')->push($category->id);

            foreach ($periods['years'] as $year) {
                $total = 0;

                foreach ($payment_requests as $payment) {
                    if ($payment->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()) {
                        foreach (['checkVouchers', 'cashVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'] as $relation) {
                            foreach ($payment->$relation as $voucher) {
                                if (Carbon::parse($voucher->date)->format('Y') == $year) {
                                    $total += ($voucher->pivot->amount - $voucher->ewt);
                                }
                            }
                        }
                    }
                }

                $totalsByCategoryYear[$category->id][$year] = $total;
                if (!isset($grandTotalPerYear[$year])) {
                    $grandTotalPerYear[$year] = 0;
                }
                $grandTotalPerYear[$year] += $total;
            }
            
        }

        return [
            'totalsByCategoryYear' => $totalsByCategoryYear,
            'grandTotalPerYear'    => $grandTotalPerYear,
        ];
    }

}