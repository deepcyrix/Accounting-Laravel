<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceItemStoreRequest;
use App\Http\Requests\ServiceItemUpdateRequest;
use App\Models\Inflows\ServiceItem;
use App\Models\Project;
use Illuminate\Http\Request;

class ServiceItemController extends Controller
{
    public function store(ServiceItemStoreRequest $request)
    {
        // dd($request);
        // $this->authorize('create', serviceItem::class);
        $serviceItem = new ServiceItem();
        $serviceItem->organization_id = auser()->active_organization_id;
        $serviceItem->name = $request->name;
        $serviceItem->description = $request->description;
        $serviceItem->unit = $request->unit;
        $serviceItem->duration = $request->duration;
        $serviceItem->amount = $request->amount;
        $serviceItem->kind = $request->kind;
        $serviceItem->vat_type = $request->vat_type;
        $serviceItem->category = $request->project_id? 'project':'service';
        $serviceItem->created_by = auser()->id;
        if($request->project_cipher){
            $project = Project::whereCode(vaultout($request->project_cipher))->first();
            $serviceItem->project_id = $project->id;
        }
        $serviceItem->save();

        if($request->project_cipher){
            return redirect()
            ->route('portal.projects.show', $request->project_cipher)
            ->withSuccess('Service Item Breakdowns saved successfully!');
        }

        return redirect()
            ->route('portal.master-lists.service-items')
            ->withSuccess('Service Item added successfully!');
    }

    public function edit($id)
    {
        $serviceItem = ServiceItem::find($id);
        return response()->json($serviceItem);
    }

    public function update(ServiceItemUpdateRequest $request, $id)
    {
        $serviceItem = ServiceItem::find($id);
        if(!$serviceItem) {
            return redirect()
            ->route('portal.master-lists.service-items')
            ->withDanger('Service Item not found!');
        }

        $serviceItem->organization_id = auser()->active_organization_id;
        $serviceItem->name = $request->name;
        $serviceItem->description = $request->description;
        $serviceItem->unit = $request->unit;
        $serviceItem->duration = $request->duration;
        $serviceItem->amount = $request->amount;
        $serviceItem->kind = $request->kind;
        $serviceItem->vat_type = $request->vat_type;
        $serviceItem->modified_by = auser()->id;
        $serviceItem->category = $request->project_id? 'project':'service';
        $serviceItem->save();

        return redirect()
            ->route('portal.master-lists.service-items')
            ->withSuccess('Service Item updated successfully!');
    }

    public function destroy($id)
    {
        $si = serviceItem::find($id)->delete();
        return redirect()->route('portal.master-lists.service-items')
            ->with('success', 'Successfully deleted service item');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $serviceItems = ServiceItem::find($bulkids);

        foreach ($serviceItems as $serviceItem) {
            $serviceItem->delete();
        }

        return redirect()->route('portal.master-lists.service-items')
            ->withSuccess('Selected entries have been deleted!');
    }
}
