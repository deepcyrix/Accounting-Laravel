<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\ArcExport;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Project;
use App\Policies\ArcReportPolicy;
use App\Services\Reports\ArcReport\ArcReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArcReportController extends Controller
{
    public function prepareIndexData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'ARC Report for '.$organization->name],
        ];

        session()->forget('reportDate');
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        session()->put('reportDate', $reportDate);
        $reportDate = Carbon::parse($reportDate)->endOfDay();
        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $search = $request->get('search', '');
        $project_status = $request->get('project_status', '');
        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
        $query = Project::organizationWide()
            ->where('contract_date', '<=', $reportDate)
            ->with([
                'invoices' => function ($query) use($reportDate, $allCategoryIds){
                    $query->where('inv_date', '<=', $reportDate);
                    $query->where('category', 'progress-billing');
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                    $query->withSum(['histories as paid_cash'=> function ($query) use ($reportDate) {
                        $query->where('date', '<=', $reportDate->copy());
                    }],'collection_history_invoice.amount');
                    $query->withSum(['statusFlags as total_cwt'=> function ($query) use ($reportDate) {
                        $query->where('date', '<=', $reportDate);
                        $query->where('name', 'Tax certificate on-hand');
                    }],'invoices.ewt');
                    $query->groupBy('code');
                    $query->withSum(['debitNotes as total_decrease' => function($query) use($reportDate){
                        $query->where('amount_type', 'decrease');
                        $query->where('date', '<=', $reportDate);
                        $query->whereHas('latestStatus', function ($query_status) {
                            $query_status->where('name', 'Approve');
                        });
                    }], 'debit_notes.total_amount');
                    $query->withSum(['debitNotes as total_increase' => function($query) use($reportDate){
                        $query->where('amount_type', 'increase');
                        $query->where('date', '<=', $reportDate);
                        $query->whereHas('latestStatus', function ($query_status) {
                            $query_status->where('name', 'Approve');
                        });
                    }], 'debit_notes.total_amount');
                },
                'customer',
                'arc',
            ])
            ->withSum(['invoices as total_tcr'=> function ($query) use ($reportDate, $allCategoryIds) {
                $query->whereNotNull('tax_code_id')
                    ->whereDoesntHave('statusFlags', function ($statusQuery) use ($reportDate) {
                        $statusQuery->where('date', '<=', $reportDate)
                                    ->where('name', 'Tax certificate on-hand');
                    });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }],'ewt')
            ->where('amount', '!=', 0)
            // ->whereHas('invoices', function ($query) use($reportDate, $allCategoryIds) {
            //     $query->where('inv_date', '<=', $reportDate);
            //     $query->where('category', 'progress-billing');
            //     $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
            //         $query->whereHas('categories', function ($q) use ($allCategoryIds) {
            //             $q->whereIn('categories.id', $allCategoryIds);
            //         });
            //     });
            // })
            ->search($search);

        $arcReportService = new ArcReportService();
        $sort = $request->get('sort', 'defaultSort');
        $direction = $request->get('direction', 'desc');
        $projectQuery = $arcReportService->sortAndPaginate($query, false, $project_status, $sort, $direction);

        $projects = $arcReportService->sortAndPaginate($query, $isPaginated, $project_status, $sort, $direction);

        $projectCollection = [];
        $projectCwt = [];
        $projecTcr = [];
        $projectCollected = [];
        $projectPercent = [];
        $projectAR = [];
        $projectTcr = [];

        foreach ($projectQuery as $project) {

            $totalCash = $project->invoices->sum('paid_cash');
            $totalCwt = $project->invoices->sum('total_cwt');
            $projectCollection[$project->id] = $totalCash;

            $projectCwt[$project->id] = $totalCwt;
            $projectCollected[$project->id] = floatval($totalCash) + floatval($totalCwt);

            $totalTcr = $project->total_tcr;
            $projectTcr[$project->id] = $totalTcr;

            $percentOfValue = 0;
            $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set
            if ($project->invoices->isNotEmpty() && $denominator != 0) {
                $percentOfValue = ($project->invoices->sum('total') / $denominator) * 100;
            }
            $projectPercent[$project->id] = $percentOfValue;

        }

        //Footer Totals
        $totalSum = $projectQuery->sum('adjusted_invoice_total');
        $totalUnbilled = $projectQuery->sum(function ($project) {
            return max(0, $project->amount - $project->invoices->sum('total'));
        });
        $totalBilled = floatval($totalSum) - (array_sum($projectCollected));
        $totalExVat = $projectQuery->sum('exvat');
        $totalVat = $projectQuery->sum('vat');
        $totalAmount = $projectQuery->sum('amount');
        $totalInvoiceExOfVat = $projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('subtotal_sales'); })->sum();
        $totalInvoiceVat = $projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('vat'); })->sum();
        $totalInvoiceAmount = $totalSum;
        $totalCollection = array_sum($projectCollection);
        $totalCwtOnHand = array_sum($projectCwt);
        $totalAmountCollected = array_sum($projectCollected);
        $totalCwtReceivable = array_sum($projectTcr);
        $totalArPerInvoice = $totalBilled;
        $totalUnbilledInvoice = max(0, $totalUnbilled);

        DB::statement("SET sql_mode=(SELECT CONCAT(@@sql_mode, ',ONLY_FULL_GROUP_BY'));");

        return compact(
            'organization',
            'breadcrumbs',
            'projects',
            // 'projectQuery',
            'projectCollection',
            'projectCwt',
            'projectCollected',
            'projectPercent',
            'projectTcr',
            'projectAR',
            'reportDate',
            'totalSum',
            'totalUnbilled',
            'totalBilled',
            'totalExVat',
            'totalVat',
            'totalAmount',
            'totalInvoiceExOfVat',
            'totalInvoiceVat',
            'totalInvoiceAmount',
            'totalCollection',
            'totalCwtOnHand',
            'totalAmountCollected',
            'totalCwtReceivable',
            'totalArPerInvoice',
            'totalUnbilledInvoice',
        );
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', ArcReportPolicy::class);

        $data = $this->prepareIndexData($request);

        if ($request->ajax()) {
            return view(
                'reports.arc-report.table',
                $data
            );
        }

        return view('reports.arc-report.index', $data);
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);

        $organization = auser()->organization;
        $project_status = request()->get('project_status', '');
        $reportDate = session('reportDate');
        $categories = request()->get('categories', []);
        ProcessExport::dispatch(
            new ArcExport($organization->id, $reportDate, $project_status, $categories,
                $request->get('sort', 'defaultSort'),
                $request->get('direction', 'desc')),
            $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()->route('portal.arc-reports.index',array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }


    public function preparePdf()
    {
        $data = $this->prepareIndexData(request(), false);
        $documentView = "reports.arc-report.document-table";
        $filename = "{$data['organization']->name} ARC Report";

        $reportTitle = "ARC Report";
        $date = date('M d Y', strtotime($data['reportDate']));
        $project_status = request()->project_status ?? 'All Status';
        request()->merge([
            'extra_details' => [
                "date" => "As of {$date}",
                "status" => "Project Status: {$project_status}"
            ]
        ]);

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
            'filename' => $filename
        ];
    }

    public function generatePdf(Request $request)
    {
        $data = $this->preparePdf();

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=".$data['filename'].".pdf",
        ]);
    }
}
