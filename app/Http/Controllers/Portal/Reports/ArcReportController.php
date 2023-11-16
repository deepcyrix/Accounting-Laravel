<?php

namespace App\Http\Controllers\Portal\Reports;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ArcReportController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'ARC Report for ' . $organization->name],
        ];

        $reportDate = request()
            ->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $search = $request->get('search', '');
        $projects = Project::organizationWide()
            ->search($search)
            ->sortable()
            ->paginate(25)
            ->withQueryString();

        $projectsx = Project::with('invoices.histories')->get();
        $projectCollection = [];
        $projectCwt = [];
        $projectCollected = [];
        $projectPercent = [];
        $projectBilled = [];
        foreach ($projectsx as $project) {
            $totalCash = $project->invoices->flatMap(function ($invoice) {
                return $invoice->histories->where('type', 'cash')->pluck('amount');
            })->sum();
            $projectCollection[$project->id] = $totalCash;

            $totalCwt = $project->invoices->flatMap(function ($invoice) {
                return $invoice->histories->where('type', 'others')->pluck('amount');
            })->sum();
            $projectCwt[$project->id] = $totalCwt;
            $projectCollected[$project->id] = floatval($totalCash) + floatval($totalCwt);

            $percentOfValue = 0;
            $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set
            if ($project->invoices->isNotEmpty() && $denominator != 0) {
                $percentOfValue = ($project->invoices->sum('ptd') / $denominator) * 100;
            }
            $projectPercent[$project->id] = $percentOfValue;

            $invoicesWithoutHistory = $project->invoices()
                ->whereDoesntHave('histories')
                ->get();
            $projectBilled[$project->id] = $invoicesWithoutHistory->sum('total');
        }

        if ($request->ajax()) {
            return view(
                'portal.reports.arc-report.table',
                compact(
                    'projects',
                    'projectCollection',
                    'projectCwt',
                    'projectCollected',
                    'projectPercent',
                    'projectBilled'
                )
            );
        }

        return view('portal.reports.arc-report.index', compact(
            'organization',
            'breadcrumbs',
            'projects',
            'projectCollection',
            'projectCwt',
            'projectCollected',
            'projectPercent',
            'projectBilled'
        ));
    }
}
