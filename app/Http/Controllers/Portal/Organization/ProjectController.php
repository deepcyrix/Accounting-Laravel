<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ProjectController extends Controller
{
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
