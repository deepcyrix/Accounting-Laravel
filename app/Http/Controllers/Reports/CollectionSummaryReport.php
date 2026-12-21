<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\CollectionSummary\ConsolidatedReport;
use App\Exports\Reports\CollectionSummary\DetailedReport;
use App\Exports\Reports\CollectionSummary\PerCustomerReport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Policies\CollectionSummaryReportPolicy;
use App\Rules\DecryptAndCheckIfExists;
use App\Services\Reports\CollectionSummary\QueryService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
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

        $invoice_collections = [];
        $sum_invoice_collections = [];
        $categories = ['sales', 'service', 'progress-billing'];
        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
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
                ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                })
                ->whereHas('histories', $rangeConditions) // Filter invoices with matching histories
                ->get();

            // Process each range
            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

                // Calculate the total for this category and range
                $invoice_collections[$category][$range['end_date']] = $invoicesQuery->flatMap(function ($invoice) use ($timeStampStart, $timeStampEnd) {
                    return $invoice->histories
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                        ->pluck('pivot.amount');
                })->sum();
            }
        }

        foreach ($validRanges as $range) {
            $totalSales = $invoice_collections['sales'][$range['end_date']];
            $totalService = $invoice_collections['service'][$range['end_date']];
            $totalProgressBilling = $invoice_collections['progress-billing'][$range['end_date']];
            $sum_invoice_collections[$range['end_date']] = $totalSales + $totalService + $totalProgressBilling;
            array_push($endOfRanges, $range['end_date']);
        }

        $dateRanges = $endOfRanges;

        $categoryOrder = ['sales', 'service', 'progress-billing'];
        $sortDate = $request->get('sort');
        $direction = strtolower($request->get('direction', 'asc')) === 'desc' ? 'desc' : 'asc';
        if ($sortDate && in_array($sortDate, $dateRanges, true)) {
            usort($categoryOrder, function ($a, $b) use ($invoice_collections, $sortDate, $direction) {
                $cmp = $invoice_collections[$a][$sortDate] <=> $invoice_collections[$b][$sortDate];

                return $direction === 'desc' ? -$cmp : $cmp;
            });
        }

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'period',
            'dateRanges',
            'invoice_collections',
            'sum_invoice_collections',
            'categoryOrder'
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

        // ==========================================================
        // Filter Request
        // ==========================================================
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

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $prepareQuery = new QueryService;
        $summaryData = $prepareQuery->prepareDetailedData(
            organization_id: $organization->id,
            category: $request->get('category', ''),
            isPaginated: $isPaginated,
            startDate: $startDate,
            endDate: $endDate,
            allCategoryIds: $allCategoryIds,
            sort: $request->get('sort'),
            direction: $request->get('direction', 'asc'),
        );

        return array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'period' => $period,
        ], $summaryData);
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
                'exists:customers,code',
                // new DecryptAndCheckIfExists('customers', 'code', 'Customer not found.'),
            ],
        ]);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
        ];

        // ==========================================================
        // Filter Request
        // ==========================================================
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
        $request->merge(['type' => $type]);
        $period = $request->period ? strtolower($request->period) : 'annually';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $customer_code = $request->customer_code ? $request->customer_code : '';
        if ($customer_code) {
            $requestCustomer = Customer::organizationWide()
                ->where('code', $customer_code)
                ->first();
        } else {
            $requestCustomer = null;
        }

        $query = Customer::select([
            'id',
            'code',
            'organization_id',
            'first_name',
            'last_name',
            'company_name',
        ])
            ->organizationWide()
            ->when($request->customer_code, function ($query) use ($customer_code) {
                $query->where('code', $customer_code);
            })
            ->whereHas('invoices', function ($query) use ($timeStampStart, $timeStampEnd) {
                $query->whereHas('histories', function ($sub_query) use ($timeStampStart, $timeStampEnd) {
                    $sub_query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
                });
            });
        // ->get()
        // ->sortBy('entry')

        if ($isPaginated) {
            $customers = $query->paginate(10);
        } else {
            $customers = $query->get()->sortBy('entry');
        }

        return [
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'period' => $period,
            'customers' => $customers,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'allCategoryIds' => $allCategoryIds,
            'requestCustomer' => $requestCustomer,
        ];

    }

    public function perCustomer(Request $request)
    {
        $this->authorize('view-any', CollectionSummaryReportPolicy::class);

        $data = $this->preparePerCustomerData($request, true);
        // Check if $data is an instance of RedirectResponse
        if ($data instanceof RedirectResponse) {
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
        $category = $request->category; // Invoice Category

        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        $sort = $request->get('sort');
        $direction = $request->get('direction', 'asc');

        $customer_code = $request->customer_code;

        $categories = $request->categories ?? [];

        switch ($type) {
            case 'consolidated':
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $categories, $sort, $direction);
                $returnRoute = 'portal.collection-summaries.index';
                break;
            case 'detailed':
                $exportClass = new DetailedReport($organization->id, $startDate, $endDate, $period, $category, $categories, $sort, $direction);
                $returnRoute = 'portal.collection-summaries.detailed';
                break;
            case 'per-customer':
                $exportClass = new PerCustomerReport($organization->id, $startDate, $endDate, $period, $customer_code, $categories, $sort, $direction);
                $returnRoute = 'portal.collection-summaries.perCustomer';
                break;
            default:
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $categories, $sort, $direction);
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
                $documentView = 'reports.collection-summary.consolidated.document-table';
                $reportTitle = 'Collection Summary Report (Consolidated)';
                $filename = "{$data['organization']->name} Collection Summary Report (Consolidated)";
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        'date_range' => "$start_date - $end_date",
                        'period' => "({$period})",
                    ],
                ]);
                break;
            case 'detailed':
                $data = $this->prepareDetailedData(request(), false);
                $documentView = 'reports.collection-summary.detailed.document-table';
                $reportTitle = 'Collection Summary Report (Detailed)';
                $filename = "{$data['organization']->name} Collection Summary Report (Detailed)";
                $period = ucfirst($data['period']);
                $view_option = ! empty(request()->select_invoices) ? ucfirst(request()->select_invoices) : 'All';
                request()->merge([
                    'extra_details' => [
                        'date_range' => "$start_date - $end_date",
                        'invoice view' => "View Invoice: {$view_option}",
                    ],
                ]);
                break;
            case 'per-customer':
                $data = $this->preparePerCustomerData(request(), false);
                // Check if $data is an instance of RedirectResponse
                if ($data instanceof RedirectResponse) {
                    return $data;  // If it's a redirect, proceed with it
                }
                $documentView = 'reports.collection-summary.per-customer.document-table';
                $reportTitle = 'Collection Summary Report (Per Customer)';
                $filename = "{$data['organization']->name} Collection Summary Report (Per Customer)";
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        'date_range' => "$start_date - $end_date",
                        'period' => "({$period})",
                    ],
                ]);
                break;
            default:
                $data = $this->prepareConsolidatedData(request(), false);
                $documentView = 'reports.collection-summary.consolidated.document-table';
                $reportTitle = 'Collection Summary Report (Consolidated)';
                $filename = "{$data['organization']->name} Collection Summary Report (Consolidated)";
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
        $data = $this->preparePdf($request->type);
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
