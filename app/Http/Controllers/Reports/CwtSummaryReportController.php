<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\CwtSummary\CustomerTab\CustomerTabSheet;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Customer;
use App\Policies\CwtSummaryReportPolicy;
use App\Services\Reports\CwtSummaryReport\CustomerService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CwtSummaryReportController extends Controller
{
    public function prepareCustomerData($request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'CWT 2307 Summary Report for '.$organization->name],
        ];

        $type = 'customers';
        $request->merge(['type' => $type]);
        $category = $request->category ?? '';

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
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));

        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
        $query = Customer::organizationWide()
            ->with([
                // 'projects',
                'invoices' => function ($query) use ($category, $timeStampStart, $timeStampEnd) {
                    $query->when($category, function ($query, $category) {
                        return $query->where('category', $category);
                    });
                    $query->whereHas('statusFlags', function ($q) {
                        $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected', 'Tax certificate on-hand'])
                            ->where('id', function ($q) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    });
                    $query->where('tax_code_id', '!=', null);
                    $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
                },
            ])
            ->whereHas('invoices', function ($query) use ($timeStampStart, $timeStampEnd) {
                $query->organizationWide();
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected', 'Tax certificate on-hand'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                });
                $query->where('tax_code_id', '!=', null);
                $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
            })
            ->withSum([
                'invoices as total_tax_cert_receivable' => function ($query) use ($timeStampStart, $timeStampEnd) {
                    $query->whereNotNull('tax_code_id');
                    $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
                    $query->whereDoesntHave('statusFlags', function ($statusQuery) use ($timeStampEnd) {
                        $statusQuery->where('created_at', '<=', $timeStampEnd)
                            ->where('name', 'Tax certificate on-hand');
                    });
                },
            ], 'ewt')
            ->withSum([
                'invoices as total_tax_cert_on_hand' => function ($query) use ($timeStampStart, $timeStampEnd) {
                    // $query->whereNotNull('tax_code_id')
                    //     ->whereHas('statusFlags', function ($statusQuery) use($timeStampStart,$timeStampEnd) {
                    //         $statusQuery->whereBetween('created_at', [$timeStampStart, $timeStampEnd])
                    //             ->where('name', 'Tax certificate on-hand');
                    //     });
                    $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
                    $query->whereHas('statusFlags', function ($q) use ($timeStampEnd) {
                        $q->where('created_at', '<=', $timeStampEnd);
                        $q->whereIn('name', ['Tax certificate on-hand'])
                            ->where('id', function ($q) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    });
                },
            ], 'ewt');

        $customerService = new CustomerService;
        $allCustomers = $query->get();
        $customers = $customerService->sortAndPaginate(
            $query,
            $isPaginated,
            $request->get('sort'),
            $request->get('direction', 'asc'),
        );

        $totalTaxCertReceivable = $customers->pluck('total_tax_cert_receivable', 'code');
        $totalTaxCertOnHand = $customers->pluck('total_tax_cert_on_hand', 'code');

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'customers',
            'totalTaxCertReceivable',
            'totalTaxCertOnHand',
            'allCustomers',
        );
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', CwtSummaryReportPolicy::class);
        $data = $this->prepareCustomerData($request, true);

        return view('reports.cwt-summary.index', $data);
    }

    public function vendor(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'CWT 2307 Summary Report for '.$organization->name],
        ];

        $type = 'vendors';
        $request->merge(['type' => $type]);

        return view('reports.cwt-summary.index', compact(
            'organization',
            'breadcrumbs',
            'type',
        ));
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

        $type = $request->type ?? 'customers';
        $period = $request->period;

        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        $category = $request->category;

        switch ($type) {
            case 'customers':
                $exportClass = new CustomerTabSheet($organization->id, $category, $startDate, $endDate,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.cwt-summaries.index';
                break;
            default:
                $exportClass = new CustomerTabSheet($organization->id, $category, $startDate, $endDate,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.cwt-summaries.index';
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

    public function preparePdf($type = 'projects')// Change default to 'conso' later
    {
        switch ($type) {
            case 'customers':
                $data = $this->prepareCustomerData(request(), false);
                $documentView = 'reports.cwt-summary.customer.document-table';
                $filename = "{$data['organization']->name} CWT 2307 Summary";
                $reportTitle = 'CWT 2307 Summary (Customer)';
                break;
            default:
                $data = $this->prepareCustomerData(request(), false);
                $documentView = 'reports.cwt-summary.customer.document-table';
                $filename = "{$data['organization']->name} CWT 2307 Summary";
                $reportTitle = 'CWT 2307 Summary (Customer)';
                break;
        }

        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        $fullHtml = $html;

        $pdf = Pdf::loadHTML($fullHtml);

        $pdf->setPaper('A2', 'landscape');

        $pdf->setOptions([
            'margin-top' => 8,
            'margin-right' => 8,
            'margin-bottom' => 10,
            'margin-left' => 8,
            'isHtml5ParserEnabled' => true,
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

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$data['filename'].'.pdf"',
        ]);
    }
}
