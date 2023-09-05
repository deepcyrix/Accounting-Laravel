<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Models\ExportRequest;
use App\Jobs\ExportDataJob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DataController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $modules = getDocModules();
        $search = $request->get('search', '');
        $exportRequests = ExportRequest::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.organization.data-exports.tabler', compact('exportRequests'));
        }

        return view('portal.organization.data-exports.index', compact(
            'breadcrumbs', 'organization', 'modules', 'exportRequests'
        ));
    }

    public function store(Request $request)
    {

        ExportDataJob::dispatch();
    }
}
