<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\ArcExport;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Project;
use App\Policies\ArcReportPolicy;
use App\Services\Reports\ArcReport\ArcReportService;
use Barryvdh\DomPDF\Facade\Pdf;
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

        $reportDate = request()
            ->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $search = $request->get('search', '');
        $query = Project::organizationWide()
            ->with(['invoices' => function ($query) {
                $query->where('category', 'progress-billing');
            }])
            ->whereHas('invoices', function ($query) {
                $query->where('category', 'progress-billing');
            })
            ->search($search)
            ->sortable();

        $arcReportService = new ArcReportService();

        // $projects = $isPaginated 
        //     ? $query->paginate(50)->withQueryString()
        //     : $query->get();

        $projects = $arcReportService->sortAndPaginate($query, $isPaginated);

        $projectQuery = Project::organizationWide()
            ->with(['invoices' => function ($query) {
                $query->where('category', 'progress-billing');
            }])
            ->whereHas('invoices', function ($query) {
                $query->where('category', 'progress-billing');
            })
            ->search($search)
            ->sortable()
            ->get();

        $projectsx = Project::with([
            'invoices' => function ($query) {
                $query->where('category', 'progress-billing');
            },
            'invoices.histories',
            'invoices.statusFlags', 
            ])
            ->search($search)
            ->organizationWide()
            ->get();
        $projectCollection = [];
        $projectCwt = [];
        $projecTcr = [];
        $projectCollected = [];
        $projectPercent = [];
        $projectBilled = [];
        $projectAR = []; 
        $projectTcr = [];
        foreach ($projectsx as $project) {
            $projectData = $this->getProjectCollectionData($project);

            // $projectAR[$project->id] = $projectData['total_collection_amount'];

            $totalCash = $project->invoices->flatMap(function ($invoice) {
                return $invoice->histories->pluck('pivot.amount');
            })->sum();
            // $totalCash = $projectData['total_actual_collected'];
            // $totalCash = $totalFull + $totalOnHand + $totalPartial;
            $totalCwt = $project->invoices->filter(function ($invoice) {
                return $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            $projectCollection[$project->id] = $totalCash;
            // $projectCollection[$project->id] = $projectData['total_collection_amount'];
            
            // $totalCwt = $project->invoices->flatMap(function ($invoice) {
            //     return $invoice->histories->where('type', 'others')->pluck('amount');
            // })->sum();
            $projectCwt[$project->id] = $totalCwt;
            $projectCollected[$project->id] = floatval($totalCash) + floatval($totalCwt);

            $totalTcr = $project->invoices->filter(function ($invoice) {
                return $invoice->tax_code_id !== null
                    && ! $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            $projectTcr[$project->id] = $totalTcr;

            $percentOfValue = 0;
            $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set
            if ($project->invoices->isNotEmpty() && $denominator != 0) {
                $percentOfValue = ($project->invoices->sum('total') / $denominator) * 100;
            }
            $projectPercent[$project->id] = $percentOfValue;

            $invoicesWithoutHistory = $project->invoices->filter(function ($invoice) {
                return $invoice->histories->isEmpty();
            });
            $projectBilled[$project->id] = $invoicesWithoutHistory->sum('total');
        }

        return compact(
            'organization',
            'breadcrumbs',
            'projects',
            'projectQuery',
            'projectCollection',
            'projectCwt',
            'projectCollected',
            'projectPercent',
            'projectBilled',
            'projectTcr',
            'projectAR'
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
        $bank_account_id = session('bank_account_id');
        $xyear = session('xyear');
        ProcessExport::dispatch(new ArcExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()->route('portal.arc-reports.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }

    function getProjectCollectionData($project)
    {
        $projectRaw = DB::table('invoices')
            ->leftJoin('collection_history_invoice', 'collection_history_invoice.invoice_id', '=', 'invoices.id')
            ->leftJoin('status_flags as on_hand_flags', function ($join) {
                $join->on('invoices.id', '=', 'on_hand_flags.flaggable_id')
                    ->where('on_hand_flags.flaggable_type', '=', 'App\\Models\\Inflows\\Invoice')
                    ->where('on_hand_flags.name', '=', 'Tax certificate on-hand');
            })
            ->select(
                'invoices.id',
                'invoices.project_id',
                'invoices.total',
                'invoices.ewt',
                'invoices.ptd',
                'invoices.balance',
                DB::raw('SUM(collection_history_invoice.amount) AS sum_collection_history_amount'),
                DB::raw('SUM(IF(on_hand_flags.id IS NOT NULL, invoices.ewt, 0)) AS total_invoice_ewt_on_hand'),
                DB::raw('SUM(IF(on_hand_flags.id IS NULL AND invoices.tax_code_id IS NOT NULL, invoices.ewt, 0)) AS total_invoice_ewt_receivable')
            )
            ->where('category', 'progress-billing')
            ->where('invoices.project_id', $project->id)
            ->groupBy(
                'invoices.id',
                'invoices.project_id',
                'invoices.total',
                'invoices.ewt',
                'invoices.ptd',
                'invoices.balance'
            )
            ->get();

        $totalCollectionAmount = $projectRaw->sum('sum_collection_history_amount');
        $totalEwt = $projectRaw->sum('ewt');
        $totalInvoiceAmount = $projectRaw->sum('total');
        $totalPaidToDate = $projectRaw->sum('ptd');
        $totalInvoiceBalance = $projectRaw->sum('balance');
        $totalEwtOnHand = $projectRaw->sum('total_invoice_ewt_on_hand');
        $totalEwtReceivable = $projectRaw->sum('total_invoice_ewt_receivable');
        $actualCollected = $totalCollectionAmount + $totalEwtOnHand;
        $outstanding = $totalInvoiceBalance;

        return [
            'total_collection_amount' => $totalCollectionAmount,
            'total_invoice_amount' => $totalInvoiceAmount,
            'total_paid_to_date' => $totalPaidToDate,
            'total_ewt' => $totalEwt,
            'total_ewt_on_hand' => $totalEwtOnHand,
            'total_ewt_receivable' => $totalEwtReceivable,
            'total_actual_collected' => $actualCollected,
            'outstanding' => $outstanding
        ];
    }

    public function preparePdf()
    {
        $data = $this->prepareIndexData(request(), false);
        $documentView = "reports.arc-report.document-table";
        $filename = "{$data['organization']->name} ARC Report";

        $reportTitle = "ARC Report";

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
