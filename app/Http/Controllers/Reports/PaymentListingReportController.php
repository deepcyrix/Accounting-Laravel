<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\PaymentListing\ConsolidatedReport;
use App\Exports\Reports\PaymentListing\DetailedReport;
use App\Exports\Reports\PaymentListing\PerVendorReport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Outflows\PaymentRequest;
use App\Models\Vendor;
use App\Policies\PaymentListingReportPolicy;
use App\Rules\DecryptAndCheckIfExists;
use App\Services\Reports\PaymentListingReport\ConsolidatedService;
use App\Services\Reports\PaymentListingReport\DetailedService;
use App\Services\Reports\PaymentListingReport\PerVendorService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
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
        $request->merge(['type' => $type]);
        $period = $request->period ? strtolower($request->period) : 'annually';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators[$period];

        $categories = ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $queryService = new ConsolidatedService;
        $arrayTotals = $queryService->calculate(
            organization_id: $organization->id,
            allCategoryIds: $allCategoryIds,
            validRanges: $validRanges,
            vouchers: $categories, // Vouchers
            startDate: $startDate,
            endDate: $endDate,
            sort: $request->input('sort'),
            direction: $request->input('direction', 'asc'),
        );

        return array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'period' => $period,

        ], $arrayTotals);
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);

        $data = $this->prepareConsolidatedData($request, false);

        return view('reports.payment-listing.index', $data);
    }

    // Payment Request Based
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
        $request->merge(['type' => $type]);
        $period = $request->period ? strtolower($request->period) : 'annually';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        $request->merge(['start_date' => $startDate, 'end_date' => $endDate]);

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
        // $categories = [$request->get('select_vouchers')] ?? ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        $categories = $request->get('select_vouchers') ? [$request->get('select_vouchers')] : ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $queryService = new DetailedService;
        $arrayTotals = $queryService->calculate(
            organization_id: $organization->id,
            allCategoryIds: $allCategoryIds,
            validRanges: $validRanges,
            vouchers: $categories, // Vouchers
            startDate: $startDate,
            endDate: $endDate,
            sort: $request->input('sort'),
            direction: $request->input('direction', 'asc'),
        );

        return array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'period' => $period,
            'validRanges' => $validRanges,
        ], $arrayTotals);
    }

    // Vendor Based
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
        $request->merge(['type' => $type]);
        $period = $request->period ? strtolower($request->period) : 'annually';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        $request->merge(['start_date' => $startDate, 'end_date' => $endDate]);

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
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $vendors = Vendor::organizationWide()
            ->with(['paymentRequests'])
            ->whereHas('paymentRequests', function ($query) use ($allCategoryIds) {
                $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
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
                        ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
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
                        ->map(function ($voucher) {
                            $amount = $voucher->pivot->amount ?? 0;
                            $ewt = $voucher->ewt ?? 0;

                            return $amount - $ewt;
                        });
                    // ->pluck('pivot.amount');

                    if ($amounts->sum() > 0) {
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

        $dateRanges = array_map(fn ($range) => $range['end_date'], $validRanges);

        $paymentRequests = $this->sortVendorPaymentRequests(
            $paymentRequests,
            $request->input('sort'),
            $request->input('direction', 'asc'),
        );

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

    protected function sortVendorPaymentRequests($paymentRequests, $sort, $direction)
    {
        if ($sort === null) {
            return $paymentRequests->values();
        }

        $descending = $direction === 'desc';

        return $paymentRequests
            ->sortBy(function ($record) use ($sort) {
                switch ($sort) {
                    case 'code':
                        return strtolower($record['code'] ?? '');
                    case 'request_date':
                        return $record['request_date'] ?? '';
                    case 'vendor':
                        return strtolower($record['vendor'] ?? '');
                    case 'req_payment_date':
                        return $record['req_payment_date'] ?? '';
                    case 'total':
                        return (float) ($record['voucher_amount'] ?? 0);
                    default:
                        return $record['date_range'] ?? '';
                }
            }, SORT_REGULAR, $descending)
            ->values();
    }

    public function detailed(Request $request)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);

        $data = $this->prepareDetailedData($request, true);

        return view('reports.payment-listing.index', $data);
    }

    public function preparePerVendorData($request, $isPaginated = false)
    {
        $validated = $request->validate([
            'vendor_code' => [
                'nullable',
                new DecryptAndCheckIfExists('vendors', 'code', 'Vendor not found.'),
            ],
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
        $request->merge(['type' => $type]);
        $period = $request->period ? strtolower($request->period) : 'annually';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));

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
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $vendor_code = $request->vendor_code !== null ? decrypt($request->vendor_code) : '';
        $requestVendor = Vendor::organizationWide()
            ->with([
                'paymentRequests' => function ($query) use ($validRanges, $allCategoryIds) {
                    $query->withSum([
                        'checkVouchers as total_check_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        },
                    ], 'check_voucher_payment_request.amount');
                    $query->withSum([
                        'cashVouchers as total_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        },
                    ], 'cash_voucher_payment_request.amount');
                    $query->withSum([
                        'pettyCashVouchers as total_petty_cash_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        },
                    ], 'payment_request_petty_cash_voucher.amount');
                    $query->withSum([
                        'telexVouchers as total_telex_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        },
                    ], 'payment_request_telex_voucher.amount');
                    $query->withSum([
                        'disbursementVouchers as total_disbursement_vouchers' => function ($query) use ($validRanges) {
                            $query->where(function ($q) use ($validRanges) {
                                foreach ($validRanges as $range) {
                                    $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                                }
                            });
                        },
                    ], 'payment_request_voucher.amount');
                    $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
            ])
            ->whereHas('paymentRequests')
            ->when($vendor_code, function ($query, $vendor_code) {
                $query->whereCode($vendor_code);
            })
            ->first();
        if (! $requestVendor) {
            return redirect()->route('portal.vendors.index')
                ->withDanger('No Vendors Found.');
        }
        $request->merge(['vendor' => $requestVendor]);

        if ($requestVendor) {
            $requestVendor->paymentRequests->transform(function ($paymentRequest) {
                $types = [
                    'total_check_vouchers' => 'checkVouchers',
                    'total_cash_vouchers' => 'cashVouchers',
                    'total_petty_cash_vouchers' => 'pettyCashVouchers',
                    'total_telex_vouchers' => 'telexVouchers',
                    'total_disbursement_vouchers' => 'disbursementVouchers',
                ];

                foreach ($types as $key => $relation) {
                    $paymentRequest->$key = $paymentRequest->{$relation}
                        ->sum(fn ($voucher) => ($voucher->pivot->amount ?? 0) - ($voucher->ewt ?? 0));
                }

                return $paymentRequest;
            });
        }

        $queryService = new PerVendorService;
        $arrayTotals = $queryService->calculate(
            organization_id: $organization->id,
            allCategoryIds: $allCategoryIds,
            validRanges: $validRanges,
            // vouchers: $categories, // Vouchers
            vendor: $requestVendor,
            isPaginated: $isPaginated,
            sort: $request->input('sort'),
            direction: $request->input('direction', 'asc'),
        );

        return array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'period' => $period,
            'validRanges' => $validRanges,
            'requestVendor' => $requestVendor,
        ], $arrayTotals);
    }

    public function perVendor(Request $request)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);

        $data = $this->preparePerVendorData($request, true);
        // Check if $data is an instance of RedirectResponse
        if ($data instanceof RedirectResponse) {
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

        if ($request->period_range) {
            $dateRange = explode(' - ', $request->period_range);
            if (! empty($dateRange[1])) {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
            }
        }

        $type = $request->type ?? 'consolidated';
        $period = $request->period ? strtolower($request->period) : 'annually';

        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        $select_vouchers = $request->select_vouchers;

        $vendor = $request->vendor;

        $categories = $request->categories;

        switch ($type) {
            case 'consolidated':
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $categories,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.payment-listings.index';
                break;
            case 'detailed':
                $exportClass = new DetailedReport($organization->id, $startDate, $endDate, $period, $select_vouchers, $categories, request()->get('sort'), request()->get('direction', 'asc'));
                $returnRoute = 'portal.payment-listings.detailed';
                break;
            case 'perVendor':
                $exportClass = new PerVendorReport($organization->id, $startDate, $endDate, $period, $vendor, $categories,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.payment-listings.perVendor';
                break;
            default:
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $categories,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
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
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function preparePdf($category = 'consolidated')
    {
        $start_date = date('M d Y', strtotime(request()->start_date ?? now()->startOfYear()->toDateString()));
        $end_date = date('M d Y', strtotime(request()->end_date ?? now()->endOfYear()->toDateString()));

        switch ($category) {
            case 'consolidated':
                $data = $this->prepareConsolidatedData(request(), false);
                $documentView = 'reports.payment-listing.consolidated.document-table';
                $reportTitle = 'Payment Listing Report (Consolidated)';
                $filename = "{$data['organization']->name} Payment Listing Report (Consolidated)";
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        'date_range' => "$start_date - $end_date",
                        'period' => "({$period})",
                    ],
                ]);
                break;
            case 'detailed':
                $data = $this->prepareDetailedVendordata(request(), false);
                $documentView = 'reports.payment-listing.detailed.document-table';
                $reportTitle = 'Payment Listing Report (Detailed)';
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
                        'date_range' => "$start_date - $end_date",
                        'period' => "({$period})",
                        'voucher option' => "View Voucher: {$formatted}",
                    ],
                ]);
                break;
            case 'perVendor':
                $data = $this->preparePerVendorData(request(), false);
                // Check if $data is an instance of RedirectResponse
                if ($data instanceof RedirectResponse) {
                    return $data;  // If it's a redirect, proceed with it
                }
                $documentView = 'reports.payment-listing.per-vendor.document-table';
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
                        'date_range' => "$start_date - $end_date",
                        'period' => "({$period})",
                        'voucher option' => "View Voucher: {$formatted}",
                    ],
                ]);
                break;
            default:
                $data = $this->prepareConsolidatedData(request(), false);
                $documentView = 'reports.payment-listing.consolidated.document-table';
                $reportTitle = 'Payment Listing Report (Consolidated)';
                $filename = "{$data['organization']->name} Payment Listing Report (Consolidated)";
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        'date_range' => "$start_date - $end_date",
                        'period' => "({$period})",
                    ],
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
            'isRemoteEnabled' => true,
        ]);

        // Render the PDF
        $pdfContent = $pdf->output();

        return [
            'pdfContent' => $pdfContent,
            'filename' => $filename,
        ];
    }

    public function generatePdf(Request $request)
    {
        $data = $this->preparePdf($request->category);
        // Check if $data is an instance of RedirectResponse
        if ($data instanceof RedirectResponse) {
            return $data;  // If it's a redirect, proceed with it
        }

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename='.$data['filename'].'.pdf',
        ]);
    }
}
