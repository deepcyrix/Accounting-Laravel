<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\ArcExport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Project;
use App\Policies\ArcReportPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArcReportController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', ArcReportPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'ARC Report for '.$organization->name],
        ];

        $reportDate = request()
            ->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $search = $request->get('search', '');
        $projects = Project::organizationWide()
            ->with(['invoices' => function ($query) {
                $query->where('category', 'progress-billing');
            }])
            ->whereHas('invoices', function ($query) {
                $query->where('category', 'progress-billing');
            })
            ->search($search)
            ->sortable()
            ->paginate(25)
            ->withQueryString();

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
            ->organizationWide()
            ->get();
        $projectCollection = [];
        $projectCwt = [];
        $projecTcr = [];
        $projectCollected = [];
        $projectPercent = [];
        $projectBilled = [];
        $projectAR = []; 
        foreach ($projectsx as $project) {
            $totalFull = $project->invoices->filter(function ($invoice){
                return $invoice->currentStatus()->name === 'Fully collected';
            })->sum('total');
            $totalOnHand = $project->invoices->filter(function ($invoice){
                return $invoice->currentStatus()->name === 'Tax certificate on-hand';
                // return $invoice->statusFlags->sortBy('created_at')->first()->name === 'Tax certificate on-hand';
            })->sum('total');

            $totalPartial = $project->invoices->filter(function ($invoice){
                return $invoice->currentStatus()->name === 'Partially collected';
                // return $invoice->statusFlags->sortBy('created_at')->first()->name === 'Partially collected';
            })->sum('ptd');

            $projectAR[$project->id] = $totalFull + $totalOnHand + $totalPartial;

            // $totalCash = $project->invoices->flatMap(function ($invoice) {
            //     return $invoice->histories->pluck('amount');
            // })->sum();
            $totalCash = $totalFull + $totalOnHand + $totalPartial;
            $totalCwt = $project->invoices->filter(function ($invoice) {
                return $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            // $totalCash -= $totalCwt;
            // $projectCollection[$project->id] = $totalFull + $totalOnHand + $totalPartial - $totalCwt;

            // if ($project->code === 'PRJ240623000100') {
                $projectData = $this->getProjectCollectionData($project->id);

                $projectCollection[$project->id] = $projectData['total_collection_amount'];
                $projectCwt[$project->id] = $projectData['total_ewt'];
                $projectCollected[$project->id] = $projectCollection[$project->id] + $projectCwt[$project->id];
            // }

            // $totalCwt = $project->invoices->flatMap(function ($invoice) {
            //     return $invoice->histories->where('type', 'others')->pluck('amount');
            // })->sum();
            // $projectCwt[$project->id] = $totalCwt;
            // $projectCollected[$project->id] = floatval($totalCash);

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

        if ($request->ajax()) {
            return view(
                'reports.arc-report.table',
                compact(
                    'projects',
                    'projectQuery',
                    'projectCollection',
                    'projectCwt',
                    'projectCollected',
                    'projectPercent',
                    'projectBilled',
                    'projectTcr',
                    'projectAR'
                )
            );
        }

        return view('reports.arc-report.index', compact(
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
        ));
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

    function getProjectCollectionData($projectId)
    {
        $projectRaw = DB::table('invoices')
            ->where('category', 'progress-billing')
            ->leftJoin('collection_history_invoice', 'collection_history_invoice.invoice_id', '=', 'invoices.id')
            ->select('invoices.id', 'invoices.project_id', 'invoices.total', 'invoices.ewt', 'invoices.ptd', 'invoices.balance', DB::raw('SUM(collection_history_invoice.amount) AS sum_collection_history_amount'))
            ->where('invoices.project_id', $projectId)
            ->groupBy('invoices.id', 'invoices.project_id', 'invoices.total', 'invoices.ewt', 'invoices.ptd', 'invoices.balance')
            ->get();

        $totalCollectionAmount = $projectRaw->sum('sum_collection_history_amount');
        $totalEwt = $projectRaw->sum('ewt');

        return [
            'total_collection_amount' => $totalCollectionAmount,
            'total_ewt' => $totalEwt,
        ];
    }
}
