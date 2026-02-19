<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Core\MasterlistController;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Approver;
use DB;
use Illuminate\Http\Request;

class ApproverController extends MasterListController
{
    public function __construct()
    {
        $this->setModuleName('approvers');
    }

    public function index(Request $request) 
    {
        // $this->authorize('view-any', Approver::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $approvers = Approver::organizationWide()
            ->sortable()
            ->search($search)
            ->paginate(50);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.approvers.table', compact('approvers'));
        }

        return view(
            'portal.organization.master-lists.approvers.index',
            compact(
                'breadcrumbs',
                'organization',
                'approvers'
            )
        );
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string',
            'position' => 'required|string',
            'remarks' => 'nullable|string|max:255',
        ]);
        DB::beginTransaction();

        try {

            $approver = new Approver();
            $approver->organization_id = auser()->active_organization_id;
            $approver->name = $request->name;
            $approver->position = $request->position;
            $approver->remarks = $request->remarks;
            $approver->save();

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['message' => 'Added approver successfully', 201]);
            }

            return redirect()
                ->route('portal.approvers.index')
                ->withSuccess('Approver saved successfully!');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Creating Approver {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        if ($request->ajax()) {
            return response()->json([
                'message' => 'Approver could not be saved. Please contact your system administrator.'
            ], 500);
        }

        return redirect()
            ->route('portal.approvers.index')
            ->withDanger(
                "Approver could not be saved. No changes were made. 
                Please contact your system administrator if the issue continues."
            );
    }
}

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $approver = Approver::where('code', $decipher)->first();
        $this->authorize('view', $approver, Approver::class);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => route('portal.approvers.index'), 'name' => 'Approvers'],
            ['name' => $approver->entry],
        ];

        return view('portal.organization.master-lists.approvers.show', compact(
            'breadcrumbs',
            'organization',
            'cipher',
            'approver',
        ));
    }

    public function edit($id)
    {
        $approver = Approver::find(decrypt($id));

        return response()->json($approver);
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required|string',
            'position' => 'required|string',
            'remarks' => 'nullable|string|max:255',
        ]);
        DB::beginTransaction();

        try {

            $approver = Approver::findOrFail(decrypt($id));
            $this->authorize('update', $approver);
            $approver->organization_id = auser()->active_organization_id;
            $approver->name = $request->name;
            $approver->position = $request->position;
            $approver->remarks = $request->remarks;
            $approver->save();

            DB::commit();

            return redirect()
                ->route('portal.approvers.index')
                ->withSuccess('Approver saved successfully!');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Updating Approver {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()
            ->route('portal.approvers.index')
            ->withDanger(
                "Approver could not be updated. No changes were made. 
                Please contact your system administrator if the issue continues."
            );
    }
}

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', Approver::class);
        $bulkids = explode(',', $request->bulkids);
        $lists = Approver::find($bulkids);
        foreach ($lists as $entry) {
            $entry->delete();
        }

        return redirect()
            ->route('portal.approvers.index')
            ->withSuccess('Selected entries have been deleted!');
    }
}
