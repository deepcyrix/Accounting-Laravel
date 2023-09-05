<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Models\ExportRequest;
use App\Jobs\ExportDataJob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DataController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $modules = getDocModules();
        $exports = ExportRequest::organizationWide()->get();
        return view('portal.organization.data-exports.index', compact(
            'breadcrumbs', 'organization', 'modules', 'exports'
        ));
    }

    public function export(Request $request)
    {
        ExportDataJob::dispatch();
    }
}
