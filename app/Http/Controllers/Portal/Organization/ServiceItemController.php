<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Exports\Masterlist\ServiceItemExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\ServiceItemStoreRequest;
use App\Http\Requests\ServiceItemUpdateRequest;
use App\Imports\ServiceItemImport;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessImport;
use App\Models\Activity;
use App\Models\Inflows\ServiceItem;
use App\Models\Project;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceItemController extends Controller
{

    public function index(Request $request)
    {
        // $this->authorize('view-any', ServiceItem::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $serviceItems = ServiceItem::organizationWide()
            ->sortable()
            ->whereNull('project_id')
            ->search($search)
            ->paginate(50);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.service-items.table', compact('serviceItems'));
        }

        $activities = Activity::organizationWide()
            ->where('subject_type', ServiceItem::class)
            ->orderBy('created_at', 'desc')
            ->get();

        return view(
            'portal.organization.master-lists.service-items.index',
            compact(
                'breadcrumbs',
                'organization',
                'serviceItems',
                'activities',
            )
        );
    }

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
                    if ($item['breakdown_description'] != null) {
                        $serviceItem->breakdowns()->create([
                            'description' => $item['breakdown_description'],
                            'qty' => $item['qty'] ?? null,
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
                    ->route('portal.service-items.index')
                    ->withSuccess('Service Item and Breakdowns saved successfully!');
            }
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Creating Service Item {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        if ($request->project_cipher) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger(
                    "Service Item could not be saved. No changes were made. 
                    Please contact your system administrator if the issue continues."
                );
        } else {
            return redirect()
                ->route('portal.service-items.index')
                ->withDanger(
                    "Service Item could not be saved. No changes were made. 
                    Please contact your system administrator if the issue continues."
                );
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
                ->route('portal.service-items.index')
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
                    if ($item['breakdown_description'] != null) {
                        $serviceItem->breakdowns()->create([
                            'description' => $item['breakdown_description'],
                            'qty' => $item['qty'] ?? null,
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
                    ->route('portal.service-items.index')
                    ->withSuccess('Service Item and Breakdowns saved successfully!');
            }
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Updating Service Item {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        if ($request->project_cipher) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger(
                    "Service Item could not be updated. No changes were made. 
                    Please contact your system administrator if the issue continues."
                );
        } else {
            return redirect()
                ->route('portal.service-items.index')
                ->withDanger(
                    "Service Item could not be updated. No changes were made. 
                    Please contact your system administrator if the issue continues."
                );
        }
    }
}

    public function destroy($id)
    {
        $si = ServiceItem::findOrFail($id);

        $si->breakdowns()->delete();
        $si->delete();

        return redirect()->back(fallback: route('portal.service-items.index'))
            ->with('success', 'Successfully deleted service item');
    }

    public function export(ExportRequest $request)
    {
        $organization = auser()->organization;

        ProcessExport::dispatch(new ServiceItemExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route('portal.service-items.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx,xls|max:30720', //30MB max size
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile')->storePublicly('imports/temp', 'local_public');
            $organization = auser()->organization;
            $creator = auser()->id;

            ProcessImport::dispatch(new ServiceItemImport($organization, $creator), $file, auth()->user(), 'local_public')
                ->onConnection('redis')
                ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_import');
        } else {
            return redirect()
                ->route('portal.service-items.index')
                ->withWarning('No Selected File');
        }

        return redirect()
            ->route('portal.service-items.index')
            ->withInfo('Your Import has begun and will processed in background.');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $serviceItems = ServiceItem::find($bulkids);

        foreach ($serviceItems as $serviceItem) {
            $serviceItem->delete();
        }

        return redirect()->route('portal.service-items.index')
            ->withSuccess('Selected entries have been deleted!');
    }
}
