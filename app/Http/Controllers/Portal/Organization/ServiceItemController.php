<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\ServiceItemStoreRequest;
use App\Http\Requests\ServiceItemUpdateRequest;
use App\Models\Inflows\ServiceItem;
use App\Models\Project;
use Exception;
use Illuminate\Support\Facades\DB;

class ServiceItemController extends Controller
{
    public function store(ServiceItemStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $serviceItem = new ServiceItem();
            $serviceItem->organization_id = auser()->active_organization_id;
            $serviceItem->name = $request->name;
            $serviceItem->description = $request->description;
            $serviceItem->unit = $request->unit;
            $serviceItem->duration = $request->duration;
            $serviceItem->amount = $request->amount;
            $serviceItem->kind = $request->kind;
            $serviceItem->vat_type = $request->vat_type;
            $serviceItem->category = $request->project_id ? 'project' : 'service';
            $serviceItem->created_by = auser()->id;
            if ($request->project_cipher) {
                $project = Project::whereCode(decrypt($request->project_cipher))->first();
                $serviceItem->project_id = $project->id;
            }
            $serviceItem->save();

            if ($request->hasServiceBreakdownGroup()) {
                collect($request->service_breakdown_group)->map(function ($item) use ($serviceItem) {
                    if ($item['breakdown_description'] != null && $item['qty'] != null) {
                        $serviceItem->breakdowns()->create([
                            'description' => $item['breakdown_description'],
                            'qty' => $item['qty'],
                        ]);
                    }
                });
            }

            DB::commit();
            if ($request->project_cipher) {
                return redirect()
                    ->route('portal.projects.show', $request->project_cipher)
                    ->withSuccess('Service Item and Breakdowns saved successfully!');
            } else {
                return redirect()
                    ->route('portal.master-lists.service-items')
                    ->withSuccess('Service Item and Breakdowns saved successfully!');
            }
        } catch (Exception $e) {
            DB::rollBack();

            if ($request->project_cipher) {
                return redirect()
                    ->route('portal.projects.show', $request->project_cipher)
                    ->withDanger('Service Item not saved..');
            } else {
                return redirect()
                    ->route('portal.master-lists.service-items')
                    ->withDanger('Service Item not saved..');
            }
        }
    }

    public function edit($id)
    {
        $serviceItem = ServiceItem::find($id);

        return response()->json(['service_item' => $serviceItem, 'service_breakdown' => $serviceItem->breakdowns]);
    }

    public function update(ServiceItemUpdateRequest $request, $id)
    {
        $serviceItem = ServiceItem::find($id);
        if (! $serviceItem) {
            return redirect()
                ->route('portal.master-lists.service-items')
                ->withDanger('Service Item not found!');
        }

        DB::beginTransaction();
        try {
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

            $serviceItem->breakdowns()->delete();

            if ($request->hasServiceBreakdownGroup()) {
                collect($request->service_breakdown_group)->map(function ($item) use ($serviceItem) {
                    if ($item['breakdown_description'] != null && $item['qty'] != null) {
                        $serviceItem->breakdowns()->create([
                            'description' => $item['breakdown_description'],
                            'qty' => $item['qty'],
                        ]);
                    }
                });
            }

            DB::commit();

            if ($request->project_cipher) {
                return redirect()
                    ->route('portal.projects.show', $request->project_cipher)
                    ->withSuccess('Service Item and Breakdowns saved successfully!');
            } else {
                return redirect()
                    ->route('portal.master-lists.service-items')
                    ->withSuccess('Service Item and Breakdowns saved successfully!');
            }
        } catch (Exception $e) {
            throw $e;
            DB::rollBack();

            if ($request->project_cipher) {
                return redirect()
                    ->route('portal.projects.show', $request->project_cipher)
                    ->withDanger('Service Item not saved..');
            } else {
                return redirect()
                    ->route('portal.master-lists.service-items')
                    ->withDanger('Service Item not saved..');
            }
        }
    }

    public function destroy($id)
    {
        $si = ServiceItem::findOrFail($id);

        $si->breakdowns()->delete();
        $si->delete();

        return redirect()->back(fallback: route('portal.master-lists.service-items'))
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
