<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\CollectionSummary\ConsolidatedReport;
use App\Exports\Reports\CollectionSummary\DetailedReport;
use App\Exports\Reports\CollectionSummary\PerCustomerReport;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Customer;
use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Policies\CollectionSummaryReportPolicy;
use App\Rules\DecryptAndCheckIfExists;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CollectionSummaryReport extends Controller
{

    public function prepareConsolidatedData(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Collection Summary Report for '.$organization->name],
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

        $invoice_collections = [];
        $sum_invoice_collections = [];
        $categories = ['sales', 'service', 'progress-billing'];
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
        // Loop through categories to fetch invoices and calculate totals
        foreach ($categories as $category) {
            $invoicesQuery = Invoice::organizationWide()
                ->with(['histories' => $rangeConditions]) // Eager-load filtered histories
                ->where('category', $category) // Filter by category
                ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                })
                ->whereHas('histories', $rangeConditions) // Filter invoices with matching histories
                ->get();

            // Process each range
            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay()->format('Y-m-d');
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay()->format('Y-m-d');

                // Calculate the total for this category and range
                $invoice_collections[$category][$range['end_date']] = $invoicesQuery->flatMap(function ($invoice) use ($timeStampStart, $timeStampEnd) {
                    return $invoice->histories
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.amount');
                })->sum();
            }
        }

        foreach($validRanges as $range){
            $totalSales = $invoice_collections['sales'][$range['end_date']];
            $totalService = $invoice_collections['service'][$range['end_date']];
            $totalProgressBilling = $invoice_collections['progress-billing'][$range['end_date']];
            $sum_invoice_collections[$range['end_date']] = $totalSales + $totalService + $totalProgressBilling;
            array_push($endOfRanges, $range['end_date']);
        }

        $dateRanges = $endOfRanges;

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'period',
            'dateRanges', 
            'invoice_collections',
            'sum_invoice_collections'
        );
    }


    public function index(Request $request)
    {
        $this->authorize('view-any', CollectionSummaryReportPolicy::class);

        $data = $this->prepareConsolidatedData($request);

        return view('reports.collection-summary.index', $data);

    }

    // Invoice Based
    public function prepareDetailedData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Collection Summary Report for '.$organization->name],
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

        $invoice_collections = [];
        $sum_invoice_collections = [];
        $category = $request->get('select_invoices', '');
        // $categories = ['sales', 'service', 'progress-billing'];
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

        $query = Invoice::organizationWide()
                ->when($category, function ($query, $category) {
                    return $query->where('category', $category);
                })
                ->with([
                    'histories' => $rangeConditions,
                    'customer'
                ]) // Eager-load filtered histories
                ->whereHas('histories', $rangeConditions) // Filter invoices with matching histories
                ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                })
                ->withSum([
                    'histories as grand_total' => function ($query) use ($rangeConditions) {
                        $query->where($rangeConditions);
                    }
                ], 'collection_history_invoice.amount')
                // ->paginate(25)
                ->orderBy('grand_total','desc')
                ;
        $totalCollections = [];

        $allInvoices = $query->get();

        $invoices = $isPaginated
            ? $query->paginate(25)->withQueryString()
            : $query->get();

        foreach ($validRanges as $range) {
            $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();
        
            // Sum all invoice amounts for this range
            $totalCollections[$range['end_date']] = $allInvoices
                ->flatMap(fn($invoice) => 
                    $invoice->histories
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.amount')
                )->sum();
        }

        // Process each invoice and its associated histories
        foreach ($invoices as $invoice) {
            $invoice_collections[$invoice->code] = [];
            
            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay()->format('Y-m-d');
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay()->format('Y-m-d');

                // Extract amounts for the given date range
                $amounts = $invoice->histories
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.amount');

                // Store the sum of amounts for this invoice and date range
                $invoice_collections[$invoice->code][$range['end_date']] = $amounts->sum();
            }
        }

        // Extract date ranges for the Blade view
        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'period',
            'dateRanges',
            'validRanges',
            'invoice_collections',
            'invoices',
            'totalCollections',
            'allInvoices',
        );
    }


    //Customer based
    public function prepareDetailedCustomerData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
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

        $category = $request->get('select_invoices', '');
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

        $query = Customer::organizationWide()
            ->with(['invoices.histories' => function ($query) {
                $query->withPivot('amount'); // Ensure the pivot data is available
            }, 'invoices' => function ($query) use($category, $rangeConditions, $allCategoryIds) {
                $query->when($category, function ($query, $category) {
                    return $query->where('category', $category);
                });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }])
            ->whereHas('invoices', function($query) use($category, $rangeConditions, $allCategoryIds){
                $query->when($category, function ($query, $category) {
                    return $query->where('category', $category);
                });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            })
            ->whereHas('invoices.histories', function ($query) use ($startDate, $endDate, $category) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
                $query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
                $query->when($category, function ($query, $category) {
                    return $query->where('category', $category);
                });
            });
        
        $customers = $isPaginated
            ? $query->paginate(25)->withQueryString()
            : $query->get();

        $invoices = collect([]);

        // Process each invoice and its associated histories
        foreach ($customers as $customer) {
            foreach ($customer->invoices as $invoice) {
                foreach ($validRanges as $range) {
                    $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay()->format('Y-m-d');
                    $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay()->format('Y-m-d');
        
                    // Filter histories for the given date range and extract amounts
                    $amounts = $invoice->histories
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.amount');
        
                    if($amounts->sum() > 0) {
                        // Store the sum of amounts for this invoice and date range
                        $record = [
                            'code' => $invoice->code,
                            'inv_date' => $invoice->inv_date,
                            'customer' => $customer->entry,
                            'due_date' => $invoice->due_date,
                            'collection_amount' => $amounts->sum(),
                            'date_range' => $range['end_date'],
                            'customer_code' => $customer->code, // Identifier
                        ];
                        $invoices->push($record);
                    }
                }
            }
        }
        $invoices = $invoices->sortByDesc('collection_amount')->values();
        $customerTotals = [];
        foreach ($customers as $customer) {
            $customerTotals[$customer->id] = $invoices
                ->where('customer_code', $customer->code)
                ->sum('collection_amount');
        }
        $customers = $customers->sortByDesc(function($customer) use ($customerTotals) {
            return $customerTotals[$customer->id] ?? 0;
        })->values();

        // Extract date ranges for the Blade view
        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'period',
            'dateRanges',
            'validRanges',
            // 'invoice_collections',
            'customers',
            'invoices',
            'customerTotals'
        );
    }

    public function detailed(Request $request)
    {
        $this->authorize('view-any', CollectionSummaryReportPolicy::class);

        $data = $this->prepareDetailedData($request, true);

        return view('reports.collection-summary.index', $data);
    }

    public function preparePerCustomerData($request, $isPaginated = false)
    {
        $validated = $request->validate([
            'customer_code' => [
                'nullable',
                new DecryptAndCheckIfExists('customers', 'code', 'Customer not found.'),
            ]
        ]);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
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

        $type = 'per-customer';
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
        $validRanges = $rangeValidators[$period];
        $endOfRanges = [];
        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $customers = Customer::select([
                'id',
                'code',
                'organization_id',
                'first_name',
                'last_name',
                'company_name'
            ])
            ->organizationWide()
            ->whereHas('invoices')
            ->get();

        $customer_code = $request->customer_code !== null ? decrypt($request->customer_code) : null;
        $requestCustomer = Customer::organizationWide()
            ->with([
                'invoices' => function ($query) use ($validRanges, $allCategoryIds) {
                    $query->withSum(['histories as grand_total' => function ($query) use ($validRanges) {
                        $query->where(function ($q) use ($validRanges) {
                            foreach ($validRanges as $range) {
                                $q->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                            }
                        });
                    }], 'collection_history_invoice.amount');
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
            ])
            ->whereHas('invoices')
            ->when($customer_code, function ($query, $customer_code) {
                $query->whereCode($customer_code);
            })
            ->first();
        if (!$requestCustomer) {
            return redirect()->route('portal.customers.index')
                ->withDanger("No Customers Found.");
        }

        $request->merge(['customer'=> $requestCustomer]);

        $invoices = collect();
        $invoice_collections = [];

        foreach ($requestCustomer->invoices as $invoice) {
            $invoice_collections[$invoice->code] = [];

            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();

                $amounts = $invoice->histories
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.amount');

                if ($amounts->sum() > 0) {
                    $invoice_collections[$invoice->code][$range['end_date']] = $amounts->sum();
                    if ($isPaginated == false) {
                        $record = [
                            'code' => $invoice->code,
                            'inv_date' => $invoice->inv_date,
                            'customer' => $requestCustomer->entry,
                            'due_date' => $invoice->due_date,
                            'collection_amount' => $amounts->sum(),
                            'date_range' => $range['end_date'],
                            'customer_code' => $requestCustomer->code, // Identifier
                        ];
                        $invoices->push($record);
                    }
                    else{
                        $invoices->push($invoice);
                    }
                }
            }
        }

        

        $totalCollections = [];
        if ($isPaginated == true) {
            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();
            
                // Sum all invoice amounts for this range
                $totalCollections[$range['end_date']] = $invoices
                    ->flatMap(fn($invoice) => 
                        $invoice->histories
                            ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                            ->pluck('pivot.amount')
                    )->sum();
            }
            $invoices = CollectionHelper::paginate($invoices, 25);
        }

        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return compact(
        'organization',
            'breadcrumbs',
            'type',
            'period',
            'dateRanges',
            'validRanges',
            'invoices',
            'invoice_collections',
            'customers',
            'requestCustomer',
            'totalCollections'
        );
    }

    public function perCustomer(Request $request)
    {
        $this->authorize('view-any', CollectionSummaryReportPolicy::class);

        $data = $this->preparePerCustomerData($request, true);
        // Check if $data is an instance of RedirectResponse
        if ($data instanceof \Illuminate\Http\RedirectResponse) {
            return $data;  // If it's a redirect, proceed with it
        }

        return view('reports.collection-summary.index', $data);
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

        $customer = $request->customer;

        $categories = $request->categories ?? [];

        switch($type) {
            case 'consolidated':
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $categories);
                $returnRoute = 'portal.collection-summaries.index';
                break;
            case 'detailed':
                $exportClass = new DetailedReport($organization->id,$startDate,$endDate, $period, $categories);
                $returnRoute = 'portal.collection-summaries.detailed';
                break;
            case 'per-customer':
                $exportClass = new PerCustomerReport($organization->id, $startDate, $endDate, $period, $customer, $categories);
                $returnRoute = 'portal.collection-summaries.perCustomer';
                break;
            default:
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $categories);
                $returnRoute = 'portal.collection-summaries.index';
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
                $documentView = "reports.collection-summary.consolidated.document-table";
                $reportTitle = "Collection Summary Report (Consolidated)";
                $filename = "{$data['organization']->name} Collection Summary Report (Consolidated)";
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        "date_range" => "$start_date - $end_date",
                        "period" => "({$period})",
                    ]
                ]);
                break;
            case 'detailed':
                $data = $this->prepareDetailedCustomerData(request(), false);
                $documentView = "reports.collection-summary.detailed.document-table";
                $reportTitle = "Collection Summary Report (Detailed)";
                $filename = "{$data['organization']->name} Collection Summary Report (Detailed)";
                $period = ucfirst($data['period']);
                $view_option = !empty(request()->select_invoices) ? ucfirst(request()->select_invoices) : 'All';
                request()->merge([
                    'extra_details' => [
                        "date_range" => "$start_date - $end_date",
                        "period" => "({$period})",
                        "invoice view" => "View Invoice: {$view_option}",
                    ]
                ]);
                break;
            case 'per-customer':
                $data = $this->preparePerCustomerData(request(), false);
                // Check if $data is an instance of RedirectResponse
                if ($data instanceof \Illuminate\Http\RedirectResponse) {
                    return $data;  // If it's a redirect, proceed with it
                }
                $documentView = "reports.collection-summary.per-customer.document-table";
                $reportTitle = "{$data['requestCustomer']->entry} Collection Summary Report";
                $filename = "{$data['requestCustomer']->entry} Collection Summary Report";
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        "date_range" => "$start_date - $end_date",
                        "period" => "({$period})",
                    ]
                ]);
                break;
            default:
                $data = $this->prepareConsolidatedData(request(), false);
                $documentView = "reports.collection-summary.consolidated.document-table";
                $reportTitle = "Collection Summary Report (Consolidated)";
                $filename = "{$data['organization']->name} Collection Summary Report (Consolidated)";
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
