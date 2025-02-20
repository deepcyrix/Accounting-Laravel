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
        $reportDate = Carbon::parse($reportDate);

        $search = $request->get('search', '');
        $query = Project::organizationWide()
            ->with(['invoices' => function ($query) use($reportDate){
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            }])
            ->whereHas('invoices', function ($query) use($reportDate) {
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            })
            ->search($search)
            ->sortable();

        $arcReportService = new ArcReportService();

        $projects = $arcReportService->sortAndPaginate($query, $isPaginated);

        $projectQuery = Project::organizationWide()
            ->with(['invoices' => function ($query) use($reportDate){
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            }])
            ->whereHas('invoices', function ($query) use($reportDate) {
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            })
            ->search($search)
            ->sortable()
            ->get();

        $projectsx = Project::with([
            'invoices' => function ($query) use($reportDate){
                $query->where('inv_date', '<=', $reportDate);
                $query->where('category', 'progress-billing');
            },
            'invoices.histories' => function ($query) use($reportDate){
                $query->where('date', '<=', $reportDate);
            },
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

            $totalCash = $project->invoices->flatMap(function ($invoice) use($reportDate) {
                return $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount');
            })->sum();
            $totalCwt = $project->invoices->filter(function ($invoice) use($reportDate) {
                return $invoice->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            $projectCollection[$project->id] = $totalCash;

            $projectCwt[$project->id] = $totalCwt;
            $projectCollected[$project->id] = floatval($totalCash) + floatval($totalCwt);

            $totalTcr = $project->invoices->filter(function ($invoice) use($reportDate) {
                return $invoice->tax_code_id !== null
                    && ! $invoice->statusFlags->where('created_at', '<=', $reportDate)->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            $projectTcr[$project->id] = $totalTcr;

            $percentOfValue = 0;
            $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set
            if ($project->invoices->isNotEmpty() && $denominator != 0) {
                $percentOfValue = ($project->invoices->sum('total') / $denominator) * 100;
            }
            $projectPercent[$project->id] = $percentOfValue;

            $invoicesWithoutHistory = $project->invoices->filter(function ($invoice) use($reportDate) {
                return $invoice->histories->where('date', '<=', $reportDate)->isEmpty();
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
            'projectAR',
            'reportDate'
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
        $reportDate = session('reportDate');
        ProcessExport::dispatch(new ArcExport($organization->id, $reportDate), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()->route('portal.arc-reports.index')
            ->withInfo('Your Export has begun and will processed in background.');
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
