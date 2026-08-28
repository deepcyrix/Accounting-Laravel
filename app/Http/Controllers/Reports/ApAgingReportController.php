<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\ApAging\Detailed;
use App\Exports\Reports\ApAging\PerVendor;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Outflows\PaymentRequest;
use App\Models\Vendor;
use App\Policies\ApAgingReportPolicy;
use App\Services\Reports\ApAgingReport\DetailedService;
use App\Services\Reports\ApAgingReport\PerVendorService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ApAgingReportController extends Controller
{
    public function index()
    {
        $this->authorize('view-any', ApAgingReportPolicy::class);

        return redirect()->route(userside().'.accounts-payable-aging-reports.detailedReport');
    }

    public function prepareDetailedReportData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Detailed Accounts Payable Aging Report for '.$organization->name],
        ];

        session()->forget('reportDate');
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        session()->put('reportDate', $reportDate);
        $reportDate = Carbon::parse($reportDate);
        $sort = $request->get('sort', 'defaultSort');
        $direction = $request->get('direction', 'asc');

        $search = $request->get('search', '');
        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $query = PaymentRequest::organizationWide()
            ->search($search)
            ->with('payee')
            ->where('request_date', '<=', $reportDate->copy())
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['For Approval', 'Approved']);
            })
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->orderBy('req_payment_date')
            // ->paginate(50)
            ;

        // $paymentRequests = $isPaginated
        //     ? $query->paginate(50)->withQueryString()
        //     : $query->get();

        $detailedService = new DetailedService();
        $paymentRequests = $detailedService->sortAndPaginate($query, $isPaginated, $reportDate, $sort, $direction);

        $paymentRequestsRep = PaymentRequest::organizationWide()
            ->search($search)
            ->with([
                'payee',
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers'
            ])
            ->where('request_date', '<=', $reportDate->copy())
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['For Approval', 'Approved']);
            })
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->orderBy('request_date')
            ->get()
            ;

        $gross_amount = $paymentRequestsRep->sum('total_amt');
        $unpaid_amount = $gross_amount - $paymentRequestsRep
            ->flatMap(function ($paymentRequest) use($reportDate){
                return $paymentRequest
                    ->relatedVoucher()
                    ->where('date', '<=', $reportDate->copy())
                    ->pluck('pivot.amount');
            })->sum();
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '>=', $reportDate->startOfDay()->copy())
            ->map(function ($item) use($reportDate) {
                return $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            })
            ->sum();
        $less_thirty = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<=', $oneDayAgo)
            ->where('req_payment_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $thirty_sixty = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $thirtyDaysAgo)
            ->where('req_payment_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $sixty_ninety = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $sixtyDaysAgo)
            ->where('req_payment_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $more_ninety = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();

        return compact(
            'organization',
            'breadcrumbs',
            'paymentRequests',
            'gross_amount',
            'unpaid_amount',
            'current',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety',
            'ninetyDaysAgo',
            'reportDate',
        );
    }

    public function detailedReport(Request $request)
    {
        $this->authorize('view-any', ApAgingReportPolicy::class);

        $data = $this->prepareDetailedReportData($request);

        // if ($request->ajax()) {
        //     return view('reports.ap-aging-report.detailed.table', compact('invoices'));
        // }

        return view('reports.ap-aging-report.detailed.index', $data);
    }

    public function preparePerVendorData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Per Vendor Accounts Payable Aging Report for '.$organization->name],
        ];

        $search = $request->get('search', '');
        session()->forget('reportDate');
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        session()->put('reportDate', $reportDate);
        $reportDate = Carbon::parse($reportDate);
        $sort = $request->get('sort', 'defaultSort');
        $direction = $request->get('direction', 'desc');

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $query = Vendor::organizationWide()
            ->search($search)
            ->with([
                'paymentRequests' => function ($query) use ($reportDate, $allCategoryIds){
                    $query->organizationWide();
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['For Approval', 'Approved']);
                    });
                    $query->where('request_date', '<=', $reportDate->copy());
                    $query->orderBy('req_payment_date');
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
            ])
            ->whereHas('paymentRequests', function ($query) use ($reportDate, $allCategoryIds) {
                $query->organizationWide();
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->whereIn('name', ['For Approval', 'Approved']);
                });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
                $query->where('request_date', '<=', $reportDate->copy());
                $query->orderBy('req_payment_date');
            })
            // ->paginate(25)
            ;

        $perVendorService = new PerVendorService();
        $vendors = $perVendorService->sortAndPaginate($query, $isPaginated, $reportDate, $sort, $direction);

        $paymentRequestsRep = PaymentRequest::organizationWide()
            ->search($search)
            ->with([
                'payee',
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers'
            ])
            ->where('request_date', '<=', $reportDate->copy())
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['For Approval', 'Approved']);
            })
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->orderBy('request_date')
            ->get()
            ;

        $gross_amount = $paymentRequestsRep->sum('total_amt');
        $unpaid_amount = $gross_amount - $paymentRequestsRep
            ->flatMap(function ($paymentRequest) use($reportDate){
                return $paymentRequest
                    ->relatedVoucher()
                    ->where('date', '<=', $reportDate->copy())
                    ->pluck('pivot.amount');
            })->sum();
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '>=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                return $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            })
            ->sum();
        $less_thirty = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<=', $oneDayAgo)
            ->where('req_payment_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $thirty_sixty = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $thirtyDaysAgo)
            ->where('req_payment_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $sixty_ninety = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $sixtyDaysAgo)
            ->where('req_payment_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $more_ninety = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();

        $grand_total = $paymentRequestsRep
            ->where('request_date', '<=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })->sum();
        $grand_total = $grand_total > 0 ? max($grand_total, 1) : 0;

        return compact(
            'organization',
            'breadcrumbs',
            'vendors',
            'gross_amount',
            'unpaid_amount',
            'current',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety',
            'ninetyDaysAgo',
            'reportDate',
            'grand_total'
        );
    }


    public function perVendor(Request $request)
    {
        $this->authorize('view-any', ApAgingReportPolicy::class);

        $data = $this->preparePerVendorData($request);

        return view('reports.ap-aging-report.per-vendor.index', $data);
    }

    public function exportDetailed(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();
        $reportDate = session()->get('reportDate');
        $categories = request()->get('categories');
        $search = $request->get('search', '');

        ProcessExport::dispatch(new Detailed($organization->id, $reportDate, $categories,
            $request->get('sort', 'defaultSort'),
            $request->get('direction', 'asc'), $search), $request->file_name, $user, 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()->route('portal.accounts-payable-aging-reports.detailedReport', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function exportPerVendor(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();
        $reportDate = session()->get('reportDate');
        $categories = request()->get('categories');
        $search = $request->get('search', '');

        ProcessExport::dispatch(new PerVendor($organization->id, $reportDate, $categories,
            $request->get('sort', 'defaultSort'),
            $request->get('direction', 'desc'), $search), $request->file_name, $user, 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()->route('portal.accounts-payable-aging-reports.perVendor', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    protected function preparePdf($category = 'detailed')
    {
        switch ($category) {
            case 'detailed':
                $data = $this->prepareDetailedReportData(request(), false);
                $documentView = "reports.ap-aging-report.detailed.document-table";
                $reportTitle = "Accounts Payables Aging Report (Detailed)";
                $filename = "{$data['organization']->name} Accounts Payable Aging Report (Detailed)";
                $date = date('M d Y', strtotime($data['reportDate']));
                request()->merge([
                    'extra_details' => [
                        "date" => "As of {$date}",
                    ]
                ]);
                break;
            case 'perVendor':
                $data = $this->preparePerVendorData(request(), false);
                $documentView = "reports.ap-aging-report.per-vendor.document-table";
                $reportTitle = "Accounts Payables Aging Report (Per Vendor)";
                $filename = "{$data['organization']->name} Accounts Payable Aging Report (Per Vendor)";
                $date = date('M d Y', strtotime($data['reportDate']));
                request()->merge([
                    'extra_details' => [
                        "date" => "As of {$date}",
                    ]
                ]);
                break;
            default:
                $data = $this->prepareDetailedReportData(request(), false);
                $documentView = "reports.ap-aging-report.detailed.document-table";
                $reportTitle = "Accounts Payables Aging Report (Detailed)";
                $filename = "{$data['organization']->name} Accounts Payable Aging Report (Detailed)";
                $date = date('M d Y', strtotime($data['reportDate']));
                request()->merge([
                    'extra_details' => [
                        "date" => "As of {$date}",
                    ]
                ]);
                break;
        }


        // Render the main content
        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        // Render the footer content
        // $footerHtml = view('reports._partials.report-footer', ['organization' => $organization])->render();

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

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=".$data['filename'].".pdf",
        ]);
    }
}
