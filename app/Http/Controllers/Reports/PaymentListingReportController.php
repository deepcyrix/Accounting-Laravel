<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\PaymentListing\PerVendorReport;
use App\Exports\Reports\PaymentListing\ConsolidatedReport;
use App\Exports\Reports\PaymentListing\DetailedReport;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Outflows\PaymentRequest;
use App\Models\Vendor;
use App\Policies\PaymentListingReportPolicy;
use App\Rules\DecryptAndCheckIfExists;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentListingReportController extends Controller
{

    public function prepareConsolidatedData(Request $request, $isPaginated = false)
    {

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Payment Listing Report for '.$organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }

        $type = 'consolidated';
        $request->merge(['type'=>$type]);
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators[$period];

        $payment_listings = [];
        $sum_payment_listings = [];
        $categories = ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        // Pre-build the valid ranges condition
        $rangeConditions = function ($query) use ($startDate, $endDate) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
            $query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
        };

        $endOfRanges = [];
        foreach ($categories as $category) {
            $paymentRequestQuery = PaymentRequest::organizationWide()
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
                        ->pluck('pivot.amount');
                })->sum();
            }
        }

        foreach($validRanges as $range){
            $totalCashVouchers = $payment_listings['cashVouchers'][$range['end_date']];
            $totalCheckVouchers = $payment_listings['checkVouchers'][$range['end_date']];
            $totalPettyCashVouchers = $payment_listings['pettyCashVouchers'][$range['end_date']];
            $totalTelexVouchers = $payment_listings['telexVouchers'][$range['end_date']];
            $totalDisbursementVouchers = $payment_listings['disbursementVouchers'][$range['end_date']];
            $sum_payment_listings[$range['end_date']] = $totalCashVouchers + $totalCheckVouchers + $totalPettyCashVouchers + $totalTelexVouchers + $totalDisbursementVouchers;

            array_push($endOfRanges, $range['end_date']);
        }
        $dateRanges = $endOfRanges;

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'period',
            'dateRanges',
            'payment_listings',
            'sum_payment_listings'
        );
    }
    public function index(Request $request)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);
        
        $data = $this->prepareConsolidatedData($request, false);

        return view('reports.payment-listing.index', $data);
    }


    //Payment Request Based
    public function prepareDetailedData(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Payment Listing Report for '.$organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }

        $type = 'detailed';
        $request->merge(['type'=>$type]);
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators[$period];
        $payment_listings = [];

        $endOfRanges = [];
        // $categories = [$request->get('select_vouchers')] ?? ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        $categories = $request->get('select_vouchers') ? [$request->get('select_vouchers')] : ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
        
        $paymentRequests = collect();  // Initialize the paymentRequests collection

        // Iterate over selected voucher types
        foreach ($categories as $voucherType) {
            $paymentRequests = $paymentRequests->merge(
                PaymentRequest::organizationWide()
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
                        ->pluck('pivot.amount')
                )->sum();
        }

        $paymentRequests = CollectionHelper::paginate($paymentRequests, 25);

        foreach($paymentRequests as $paymentRequest)
        {
            $payment_listings[$paymentRequest->code] = [];
            foreach($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

                $amounts = $paymentRequest->relatedVoucher()
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.amount');

                $payment_listings[$paymentRequest->code][$range['end_date']] = $amounts->sum();
            }
        }
        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'period',
            'dateRanges',
            'validRanges',
            'payment_listings',
            'paymentRequests',
            'totalPaymentRequest',
            'allPaymentRequests',
        );
    }

    //Vendor Based
    public function prepareDetailedVendordata(Request $request, $isPaginated = false)
    {

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Payment Listing Report for '.$organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }

        $type = 'detailed';
        $request->merge(['type'=>$type]);
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators[$period];

        $endOfRanges = [];

        $categories = $request->get('select_vouchers') ? [$request->get('select_vouchers')] : ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $vendors = Vendor::organizationWide()
            ->with(['paymentRequests'])
            ->whereHas('paymentRequests', function ($query) use($allCategoryIds) {
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            })
            ->get();

        $paymentRequests = collect([]);

        foreach ($vendors as $vendor) {
            $vendorPaymentRequests = collect(); // Vendor-specific collection for PaymentRequests
        
            // Fetch payment requests for this vendor based on selected voucher categories
            foreach ($categories as $voucherType) {
                $vendorPaymentRequests = $vendorPaymentRequests->merge(
                    $vendor->paymentRequests()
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
                        ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                            $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                                $q->whereIn('categories.id', $allCategoryIds);
                            });
                        })
                        ->get()
                );
            }
        
            // Process each PaymentRequest for the vendor
            foreach ($vendorPaymentRequests as $paymentRequest) {
        
                foreach ($validRanges as $range) {
                    $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
                    $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();
        
                    // Calculate the total amounts for related vouchers within the date range
                    $amounts = $paymentRequest->relatedVoucher()
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.amount');
                    
                    if($amounts->sum() > 0) {
                        $record = [
                            'code' => $paymentRequest->code,
                            'request_date' => $paymentRequest->request_date,
                            'vendor' => $vendor->entry,
                            'req_payment_date' => $paymentRequest->req_payment_date,
                            'voucher_amount' => $amounts->sum(),
                            'date_range' => $range['end_date'],
                            'vendor_code' => $vendor->code, // Identifier
                        ];
                        $paymentRequests->push($record);
                    }
                }
            }
        }
        
        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'period',
            'dateRanges',
            'validRanges',
            'paymentRequests',
            'vendors',
        );
    }

    public function detailed(Request $request)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);
        
        $data = $this->prepareDetailedData($request, true);

        return view('reports.payment-listing.index', $data);
    }


    public function preparePerVendorData($request, $isPaginated = false)
    {
        // dd(decrypt($request->vendor_code));
        $validated = $request->validate([
            'vendor_code' => [
                'nullable',
                new DecryptAndCheckIfExists('vendors', 'code', 'Vendor not found.'),
            ]
        ]);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Payment Listing Report for '.$organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }

        $type = 'perVendor';
        $request->merge(['type'=>$type]);
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators[$period];

        $endOfRanges = [];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $vendors = Vendor::select([
                'id',
                'code',
                'organization_id',
                'first_name',
                'last_name',
                'company_name'
            ])
            ->organizationWide()
            ->whereHas('paymentRequests', function($query) use($allCategoryIds){
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            })
            ->get();

        $vendor_code = $request->vendor_code !== null ? decrypt($request->vendor_code) : '';
        $requestVendor = Vendor::organizationWide()
            ->with([
                'paymentRequests' => function ($query) use ($validRanges, $allCategoryIds){
                    $query->withSum([
                        'checkVouchers as total_check_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'check_voucher_payment_request.amount');
                    $query->withSum([
                        'cashVouchers as total_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'cash_voucher_payment_request.amount');
                    $query->withSum([
                        'pettyCashVouchers as total_petty_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_petty_cash_voucher.amount');
                    $query->withSum([
                        'telexVouchers as total_telex_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_telex_voucher.amount');
                    $query->withSum([
                        'disbursementVouchers as total_disbursement_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        }
                    ], 'payment_request_voucher.amount');
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                }
            ])
            ->whereHas('paymentRequests')
            ->when($vendor_code, function ($query, $vendor_code) {
                $query->whereCode($vendor_code);
            })
            ->first();
        if (!$requestVendor) {
            return redirect()->route('portal.vendors.index')
                ->withDanger("No Vendors Found.");
        }
        $request->merge(['vendor'=>$requestVendor]);
        
        $paymentRequests = collect();
        $payment_listings = [];

        foreach ($requestVendor->paymentRequests as $paymentRequest) {
            $payment_listings[$paymentRequest->code] = [];

            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();
                
                $amounts = $paymentRequest->relatedVoucher()
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.amount');
            
                if ($amounts->sum() > 0) {
                    $payment_listings[$paymentRequest->code][$range['end_date']] = $amounts->sum();
                    if ($isPaginated == false) {
                        $record = [
                            'code' => $paymentRequest->code,
                            'request_date' => $paymentRequest->request_date,
                            'vendor' => $requestVendor->entry,
                            'req_payment_date' => $paymentRequest->req_payment_date,
                            'collection_amount' => $amounts->sum(),
                            'date_range' => $range['end_date'],
                            'vendor_code' => $requestVendor->code, // Identifier
                        ];
                        $paymentRequests->push($record);
                    }
                    else{
                        $paymentRequests->push($paymentRequest);
                    }
                }
            }
            
        }
        
        $totalPaymentRequest = [];
        // Paginate results
        if ($isPaginated == true) {
            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();

                $totalPaymentRequest[$range['end_date']] = $paymentRequests
                    ->flatMap(fn($paymentRequest) => 
                        $paymentRequest->relatedVoucher()
                            ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                            ->pluck('pivot.amount')
                    )->sum();
            }
            $paymentRequests = CollectionHelper::paginate($paymentRequests, 25);
        }
            
        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'period',
            'dateRanges',
            'validRanges',
            'paymentRequests',
            'payment_listings',
            'vendors',
            'requestVendor',
            'totalPaymentRequest',
        );
    }

    public function perVendor(Request $request)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);

        $data = $this->preparePerVendorData($request, true);
        // Check if $data is an instance of RedirectResponse
        if ($data instanceof \Illuminate\Http\RedirectResponse) {
            return $data;  // If it's a redirect, proceed with it
        }
        return view('reports.payment-listing.index', $data);

    } 

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        $type = $request->type ?? 'consolidated';
        $period = $request->period;

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $select_vouchers = $request->select_vouchers;

        $vendor = $request->vendor;

        $categories = $request->categories;

        switch($type) {
            case 'consolidated':
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $categories);
                $returnRoute = 'portal.payment-listings.index';
                break;
            case 'detailed':
                $exportClass = new DetailedReport($organization->id,$startDate,$endDate, $period , $select_vouchers, $categories);
                $returnRoute = 'portal.payment-listings.detailed';
                break;
            case 'perVendor':
                $exportClass = new PerVendorReport($organization->id, $startDate, $endDate, $period, $vendor, $categories);
                $returnRoute = 'portal.payment-listings.perVendor';
                break;
            default:
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $categories);
                $returnRoute = 'portal.payment-listings.index';
                break;
        }

        ProcessExport::dispatch(
            $exportClass, 
            $request->file_name, 
            $user, 
            'local_public'
        )
        ->onConnection('redis')
        ->onQueue('export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function preparePdf($category = 'consolidated')
    {
        $start_date = date('M d Y', strtotime(request()->start_date ?? '-6 days'));
        $end_date = date('M d Y', strtotime(request()->end_date ?? 'now'));

        switch ($category) {
            case 'consolidated':
                $data = $this->prepareConsolidatedData(request(), false);
                $documentView = "reports.payment-listing.consolidated.document-table";
                $reportTitle = "Payment Listing Report (Consolidated)";
                $filename = "{$data['organization']->name} Payment Listing Report (Consolidated)";
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        "date_range" => "$start_date - $end_date",
                        "period" => "({$period})",
                    ]
                ]);
                break;
            case 'detailed':
                $data = $this->prepareDetailedVendordata(request(), false);
                $documentView = "reports.payment-listing.detailed.document-table";
                $reportTitle = "Payment Listing Report (Detailed)";
                $filename = "{$data['organization']->name} Payment Listing Report (Detailed)";
                $period = ucfirst($data['period']);
                $voucherLabels = [
                    'cashVouchers' => 'Cash Voucher',
                    'checkVouchers' => 'Check Voucher',
                    'pettyCashVouchers' => 'Petty Cash Voucher',
                    'telexVouchers' => 'Telex Voucher',
                    'disbursementVouchers' => 'Disbursement Voucher',
                ];
                $voucher_options = request()->select_vouchers ?? [];

                $formatted = collect($voucher_options)->map(function ($option) use ($voucherLabels) {
                    return $voucherLabels[$option] ?? $option;
                })->first() ?? 'All';
                request()->merge([
                    'extra_details' => [
                        "date_range" => "$start_date - $end_date",
                        "period" => "({$period})",
                        "voucher option" => "View Voucher: {$formatted}"
                    ]
                ]);
                break;
            case 'perVendor':
                $data = $this->preparePerVendorData(request(), false);
                // Check if $data is an instance of RedirectResponse
                if ($data instanceof \Illuminate\Http\RedirectResponse) {
                    return $data;  // If it's a redirect, proceed with it
                }
                $documentView = "reports.payment-listing.per-vendor.document-table";
                $reportTitle = "{$data['requestVendor']->entry} Payment Listing Report";
                $filename = "{$data['requestVendor']->entry} Payment Listing Report";
                $period = ucfirst($data['period']);
                $voucherLabels = [
                    'cashVouchers' => 'Cash Voucher',
                    'checkVouchers' => 'Check Voucher',
                    'pettyCashVouchers' => 'Petty Cash Voucher',
                    'telexVouchers' => 'Telex Voucher',
                    'disbursementVouchers' => 'Disbursement Voucher',
                ];
                $voucher_options = request()->select_vouchers ?? [];

                $formatted = collect($voucher_options)->map(function ($option) use ($voucherLabels) {
                    return $voucherLabels[$option] ?? $option;
                })->first() ?? 'All';
                request()->merge([
                    'extra_details' => [
                        "date_range" => "$start_date - $end_date",
                        "period" => "({$period})",
                        "voucher option" => "View Voucher: {$formatted}"
                    ]
                ]);
                break;
            default:
                $data = $this->prepareConsolidatedData(request(), false);
                $documentView = "reports.payment-listing.consolidated.document-table";
                $reportTitle = "Payment Listing Report (Consolidated)";
                $filename = "{$data['organization']->name} Payment Listing Report (Consolidated)";
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        "date_range" => "$start_date - $end_date",
                        "period" => "({$period})",
                    ]
                ]);
                break;
        }

        // Render the main content
        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        // Combine the main content and footer
        $fullHtml = $html;

        // Load the HTML into DOMPDF
        $pdf = Pdf::loadHTML($fullHtml);

        // Set paper size and orientation if needed
        $pdf->setPaper('A2', 'landscape');

        // Set margins (top, right, bottom, left)
        $pdf->setOptions([
            'margin-top' => 8,
            'margin-right' => 8,
            'margin-bottom' => 21,
            'margin-left' => 8,
            'isRemoteEnabled' => true
        ]);

        // Render the PDF
        $pdfContent = $pdf->output();

        return [
            'pdfContent' => $pdfContent,
            'filename' => $filename
        ];
    }

    public function generatePdf(Request $request)
    {
        $data = $this->preparePdf($request->category);
        // Check if $data is an instance of RedirectResponse
        if ($data instanceof \Illuminate\Http\RedirectResponse) {
            return $data;  // If it's a redirect, proceed with it
        }

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=".$data['filename'].".pdf",
        ]);
    }
}
