<?php

namespace App\Http\Controllers\Portal\Reports;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Invoice;
use App\Models\Project;
use Carbon\Carbon;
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
        // foreach($projects as $project) {

        // }

        if ($request->ajax()) {
            return view('portal.reports.arc-report.table', compact('projects'));
        }

        return view('portal.reports.arc-report.index', compact(
            'organization',
            'breadcrumbs',
            'projects',
        ));
    }
}
