<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\DataExportRequest;
use App\Jobs\ExportModuleToExcel;
use App\Jobs\ZipExportedFiles;
use App\Models\ExportRequest;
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
            'breadcrumbs',
            'organization',
            'modules',
            'exportRequests'
        ));
    }

    public function store(DataExportRequest $request)
    {
        $exportRequest = ExportRequest::create([
            'organization_id' => auser()->active_organization_id,
            'user_id' => auser()->id,
            'modules' => json_encode($request->modules),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'ongoing',
            'file_path' => null,
            'start_time' => now(),
            'end_time' => null,
            'file_size' => null,
        ]);

        $excelFilePaths = [];
        foreach (json_decode($exportRequest->modules) as $module) {
            $job = new ExportModuleToExcel($exportRequest, $module);
            dispatch($job);
            $excelFilePaths[] = $job->getExcelFilePath();
        }

        $zipJob = new ZipExportedFiles($excelFilePaths, $exportRequest);
        dispatch($zipJob);

        return redirect()->route('portal.organization.data-management.index')->withSuccess('Export process started..');
    }

    public function download($id)
    {
        $exportRequest = ExportRequest::findOrFail($id);
        if ($exportRequest && $exportRequest->file_path) {
            return response()->download($exportRequest->file_path);
        } else {
            abort(404);
        }
    }
}
