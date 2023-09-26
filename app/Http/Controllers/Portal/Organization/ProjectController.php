<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = vaultout($cipher);
        $project = Project::where('code', $decipher)->with('invoices')->first();
        $invoices = $project->invoices()->where('category', 'progress-billing')->paginate(10);

        $invoices->setCollection($invoices->groupBy('project'));
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => route('portal.master-lists.projects'), 'name' => 'Projects'],
            ['name' => $project->name],
        ];

        return view('portal.organization.master-lists.projects.show', compact(
            'breadcrumbs',
            'organization',
            'cipher',
            'project',
            'invoices'
        ));
    }

    public function destroy($id)
    {
        $si = Project::find($id)->delete();

        return redirect()->route('portal.master-lists.projects')->with('success', 'Successfully Deleted Project');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $projects = Project::find($bulkids);

        foreach ($projects as $project) {
            $project->delete();
        }

        return redirect()->route('portal.master-lists.projects')
            ->with('success', 'Selected entries have been deleted!');
    }
}
