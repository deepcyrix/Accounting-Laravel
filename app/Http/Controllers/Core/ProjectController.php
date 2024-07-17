<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Deep\ProjectStoreRequest;
use App\Http\Requests\Deep\ProjectUpdateRequest;
use App\Models\Organization;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Service Items'],
        ];

        $search = $request->get('search', '');
        $projects = Project::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $organizations = Organization::all();

        if ($request->ajax()) {
            return view('core.projects.table', compact('projects'));
        }

        return view('core.projects.index', compact('breadcrumbs', 'organizations', 'projects', 'search'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProjectStoreRequest $request)
    {
        $project = new Project();
        $project->name = $request->name;
        $project->organization_id = $request->organization_id;
        $project->start = $request->start;
        $project->due = $request->due;
        $project->amount = $request->amount ?? 0;
        $project->remarks = $request->remarks;
        $project->save();
        $project->organization_id = $request->organization_id;
        $project->save();

        return redirect()->route('core.projects.index')->with('success', 'Successfully Created Project');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $si = Project::find($id);

        return response()->json($si);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProjectUpdateRequest $request, $id)
    {
        $validated = $request->validated();

        $project = Project::find($id);
        $project->name = $request->name;
        $project->organization_id = $request->organization_id;
        $project->start = $request->start;
        $project->due = $request->due;
        $project->amount = $request->amount ?? 0;
        $project->remarks = $request->remarks;
        $project->save();

        return redirect()
            ->route('core.projects.index')
            ->with('success', 'Successfully Updated Project');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $si = Project::findOrFail($id)->delete();

        return redirect()->route('core.projects.index')->with('success', 'Successfully Deleted Project');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $projects = Project::find($bulkids);

        foreach ($projects as $p) {
            $p->delete();
        }

        return redirect()->route('core.projects.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function ajaxStore(ProjectStoreRequest $request)
    {
        $project = new Project();
        $project->name = $request->name;
        $project->organization_id = auser()->active_organization_id;
        // $project->start = $request->start;
        // $project->due = $request->due;
        $project->amount = $request->amount ?? 0;
        $project->remarks = $request->remarks;
        $project->customer_id = $request->customer_id;
        // $project->vendor_id = $request->vendor_id;
        $project->save();
        $project->vendors()->attach($request->vendors);

        return response()->json([
            'message' => 'Successfully Created Project',
            'project' => $project,
        ]);
    }

    public function ajaxUpdate(ProjectUpdateRequest $request)
    {
        $project = Project::findOrFail($request->project_id);
        $project->name = $request->name;
        $project->organization_id = auser()->active_organization_id;
        $project->customer_id = $request->customer_id;
        // $project->vendor_id = $request->vendor_id;
        // $project->start = $request->start;
        // $project->due = $request->due;
        $project->amount = $request->amount ?? 0;
        $project->remarks = $request->remarks;
        $project->save();
        $project->vendors()->attach($request->vendors);

        return response()->json([
            'message' => 'Project updated successfully',
            'project' => $project,
        ]);
    }
}
