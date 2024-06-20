<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Inflows\ServiceItem;
// use App\Http\Requests\Masterlist\ServiceBreakdownStoreRequest;
// use App\Http\Requests\Masterlist\ServiceBreakdownUpdateRequest;
use App\Models\Inflows\ServiceItemBreakdown;
use Illuminate\Http\Request;

class ServiceBreakdownController extends Controller
{
    public function store(Request $request)
    {
        $count = count($request->service_breakdown_group);
        for ($i = 0; $i < $count; $i++) {
            $serviceBreakdown = new ServiceItemBreakdown();
            $serviceBreakdown->service_item_id = $request->service_item_id;
            $serviceBreakdown->description = $request->service_breakdown_group[$i]['description'];
            $serviceBreakdown->qty = $request->service_breakdown_group[$i]['qty'];
            $serviceBreakdown->save();
        }

        return redirect()
            ->route('portal.projects.show', $request->project_cipher)
            ->withSuccess('Service Item Breakdowns saved successfully!');
    }

    public function edit($id)
    {
        $serviceBreakdown = ServiceItemBreakdown::find($id);

        return response()->json($serviceBreakdown);
    }

    public function update(ServiceItemUpdateRequest $request, $id)
    {
        $serviceItem = ServiceItem::find($id);
        if (! $serviceItem) {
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
        $serviceItem->category = $request->project_id ? 'project' : 'service';
        $serviceItem->save();

        return redirect()
            ->route('portal.master-lists.service-items')
            ->withSuccess('Service Item updated successfully!');
    }

    public function destroy($id)
    {
        $si = ServiceItem::findOrFail($id)->delete();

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
