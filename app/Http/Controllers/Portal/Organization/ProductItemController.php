<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Exports\Masterlist\ProductItemExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\ProductItemStoreRequest;
use App\Http\Requests\ProductItemUpdateRequest;
use App\Imports\ProductItemImport;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessImport;
use App\Models\Activity;
use App\Models\Inflows\ProductItem;
use App\Models\Project;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductItemController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', ProductItem::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $productItems = ProductItem::organizationWide()
            ->sortable()
            ->whereNull('project_id')
            ->search($search)
            ->paginate(50);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.product-items.table', compact('productItems'));
        }

        $activities = Activity::organizationWide()
            ->where('subject_type', ProductItem::class)
            ->orderBy('created_at', 'desc')
            ->get();

        return view(
            'portal.organization.master-lists.product-items.index',
            compact(
                'breadcrumbs',
                'organization',
                'productItems',
                'activities'
            )
        );
    }

    public function store(ProductItemStoreRequest $request)
    {
        DB::beginTransaction();

        try {

            $productItem = new ProductItem();
            $productItem->organization_id = auser()->active_organization_id;
            $productItem->name = $request->name;
            $productItem->description = $request->description;
            $productItem->unit = $request->unit;
            $productItem->duration = $request->duration;
            $productItem->amount = $request->amount;
            $productItem->kind = $request->kind;
            $productItem->vat_type = $request->vat_type;
            $productItem->category = $request->project_id ? 'project' : 'product';
            $productItem->created_by = auser()->id;
            if ($request->project_cipher) {
                $project = Project::whereCode(decrypt($request->project_cipher))->first();
                $productItem->project_id = $project->id;
            }
            $productItem->save();

            if ($request->hasProductBreakdownGroup()) {
                collect($request->product_breakdown_group)->map(function ($item) use ($productItem) {
                    if ($item['breakdown_description'] != null) {
                        $productItem->breakdowns()->create([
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
                    ->withSuccess('Product Item and Breakdowns saved successfully!');
            } else {
                return redirect()
                    ->route('portal.product-items.index')
                    ->withSuccess('Product Item and Breakdowns saved successfully!');
            }
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Creating Product Item {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        if ($request->project_cipher) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger(
                    "Product Item could not be saved. No changes were made.
                    Please contact your system administrator if the issue continues."
                );
        } else {
            return redirect()
                ->route('portal.product-items.index')
                ->withDanger(
                    "Product Item could not be saved. No changes were made.
                    Please contact your system administrator if the issue continues."
                );
        }
    }
}

    public function edit($id)
    {
        $productItem = ProductItem::find($id);

        return response()->json(['product_item' => $productItem, 'product_breakdown' => $productItem->breakdowns]);
    }

    public function update(ProductItemUpdateRequest $request, $id)
    {
        /** @var \App\Models\Inflows\ProductItem $productItem */
        $productItem = ProductItem::find($id);
        if (! $productItem) {
            return redirect()
                ->route('portal.product-items.index')
                ->withDanger('Product Item not found!');
        }

        DB::beginTransaction();

        try {

            $productItem->organization_id = auser()->active_organization_id;
            $productItem->name = $request->name;
            $productItem->description = $request->description;
            $productItem->unit = $request->unit;
            $productItem->duration = $request->duration;
            $productItem->amount = $request->amount;
            $productItem->kind = $request->kind;
            $productItem->vat_type = $request->vat_type;
            $productItem->modified_by = auser()->id;
            $productItem->category = $request->project_id ? 'project' : 'product';
            $productItem->save();

            $productItem->breakdowns()->delete();

            if ($request->hasProductBreakdownGroup()) {
                collect($request->product_breakdown_group)->map(function ($item) use ($productItem) {
                    if ($item['breakdown_description'] != null) {
                        $productItem->breakdowns()->create([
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
                    ->withSuccess('Product Item and Breakdowns saved successfully!');
            } else {
                return redirect()
                    ->route('portal.product-items.index')
                    ->withSuccess('Product Item and Breakdowns saved successfully!');
            }
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Updating Product Item {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        if ($request->project_cipher) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger(
                    "Product Item could not be updated. No changes were made.
                    Please contact your system administrator if the issue continues."
                );
        } else {
            return redirect()
                ->route('portal.product-items.index')
                ->withDanger(
                    "Product Item could not be updated. No changes were made.
                    Please contact your system administrator if the issue continues."
                );
        }
    }
}

    public function destroy($id)
    {
        $si = ProductItem::findOrFail($id);

        $si->breakdowns()->delete();
        $si->delete();

        return redirect()->back(fallback: route('portal.product-items.index'))
            ->with('success', 'Successfully deleted product item');
    }

    public function export(ExportRequest $request)
    {
        $organization = auser()->organization;

        ProcessExport::dispatch(new ProductItemExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route('portal.product-items.index')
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

            ProcessImport::dispatch(new ProductItemImport($organization, $creator), $file, auth()->user(), 'local_public')
                ->onConnection('redis')
                ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_import');
        } else {
            return redirect()
                ->route('portal.product-items.index')
                ->withWarning('No Selected File');
        }

        return redirect()
            ->route('portal.product-items.index')
            ->withInfo('Your Import has begun and will processed in background.');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $productItems = ProductItem::find($bulkids);

        foreach ($productItems as $productItem) {
            $productItem->delete();
        }

        return redirect()->route('portal.product-items.index')
            ->withSuccess('Selected entries have been deleted!');
    }
}
