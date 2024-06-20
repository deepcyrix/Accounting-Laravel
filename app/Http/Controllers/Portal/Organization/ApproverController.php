<?php

namespace App\Http\Controllers\Portal\Organization;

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
                ->route('portal.master-lists.approvers')
                ->withSuccess('Approver saved successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->route('portal.master-lists.approvers')
                ->withDanger('Approver not saved..');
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
            ['link' => route('portal.master-lists.approvers'), 'name' => 'Approvers'],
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
                ->route('portal.master-lists.approvers')
                ->withSuccess('Approver saved successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->route('portal.master-lists.approvers')
                ->withDanger('Approver not saved..');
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
            ->route('portal.master-lists.approvers')
            ->withSuccess('Selected entries have been deleted!');
    }
}
