<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Policies\ArcReportPolicy;
use Illuminate\Http\Request;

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
        foreach ($projectsx as $project) {
            $totalCash = $project->invoices->flatMap(function ($invoice) {
                // return $invoice->histories->where('type', 'cash')->pluck('amount');
                return $invoice->histories->pluck('amount');
            })->sum();
            $totalCwt = $project->invoices->filter(function ($invoice) {
                return $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
            })->sum('ewt');
            $totalCash -= $totalCwt;
            $projectCollection[$project->id] = $totalCash;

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
                $percentOfValue = ($project->invoices->sum('ptd') / $denominator) * 100;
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
                    'projectTcr'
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
            'projectTcr'
        ));
    }
}
