<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Str;

class ProjectController extends Controller
{
    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = vaultout($cipher);
        $project = Project::where('code', $decipher)->with('invoices')->first();
        $invoices = $project->invoices()->where('category', 'progress-billing')->paginate(10);
        if($invoices) {
            $invoices->setCollection($invoices->groupBy('project'));
        }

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

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);
        $this->uploadForm($cipher);

        return redirect()
            ->route('portal.projects.show', $cipher)
            ->withSuccess("Project Contract file has been uploaded.");
    }

    protected function uploadForm($cipher, $isForm = true, $remarks = null)
    {
        $project = Project::whereCode(vaultout($cipher))->firstOrFail();
        if ($project) {
            $uuid = Str::uuid();
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('project-contracts/' . $project->organization->code, $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => $isForm ? 'ff' : 'sf',
                    'remarks' => $remarks,
                    'creator_id' => auser()->id,
                ]);
                $project->attachments()->save($media);
            }
            tracelog($project, 'uploaded with form file');
        }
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
