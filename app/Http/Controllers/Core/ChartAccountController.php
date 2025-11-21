<?php

namespace App\Http\Controllers\Core;

use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ChartAccountFormRequest;
use App\Models\Core\ChartAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChartAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', ChartAccount::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => 'Chart Of Acconunts'],
        ];
        $search = $request->get('search', '');
        $filter = $request->get('filter'); // Asset, Liability, etc.

         // Fetch root-level parents
        $roots = ChartAccount::whereIsRoot()
            ->organizationWide()
            ->orderBy('_lft')
            ->get();

        $leaves = ChartAccount::defaultOrder()
            ->organizationWide()
            ->search($search)
            ->whereIsLeaf()
            ->withDepth() // adds a `depth` attribute to each model in the collection
            ->get();

        // find the maximum depth among the leaf nodes
        $maxDepth = $leaves->max('depth');

        $tree = ChartAccount::defaultOrder()
            ->with([
                'descendants',
                'ancestors'
            ])
            ->withDepth()
            ->having('depth', $maxDepth)
            ->organizationWide()
            ->search($search)
            ->get();

        if ($filter) {
            $tree = collect($tree)->filter(function ($acc) use ($filter) {
                return optional($acc->ancestors->first())->label_name === $filter;
            });
        }
        $chart_accounts = CollectionHelper::paginate($tree, 25);

        return view(
            'portal.organization.master-lists.chart-accounts.index',
            [
                'breadcrumbs' => $breadcrumbs,
                'search' => $search,
                'chart_accounts' => $chart_accounts,
                'filter' => $filter,
                'roots' => $roots,
                'maxDepth' => $maxDepth
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ChartAccountFormRequest $request)
    {
        $this->authorize('create', ChartAccount::class);

        $entry = new ChartAccount();
        $entry->organization_id = auser()->active_organization_id;
        $entry->label_name = $request->name;
        $entry->slug_name = Str::slug($request->name, '_');
        $entry->description = $request->description;
        // $entry->color = $request->color;
        if ($request->parent_id) {
            $entry->parent_id = $request->parent_id;
        }
        $entry->save();

        return redirect()
            ->route('portal.chart-accounts.index')
            ->withSuccess("Successfully created chart of account");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ChartAccountFormRequest $request, $id)
    {
        $entry = ChartAccount::findOrFail(decrypt($id));
        $this->authorize('update', $entry, ChartAccount::class);

        $entry->label_name = $request->name;
        $entry->slug_name = Str::slug($request->name, '_');
        $entry->description = $request->description;
        // $entry->color = $request->color;
        if ($request->parent_id) {
            $entry->parent_id = $request->parent_id;
        }
        else {
            $entry->parent_id = null;
        }
        $entry->save();

        return redirect()
            ->route('portal.chart-accounts.index')
            ->withSuccess("Successfully updated chart of account");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $coa = ChartAccount::findOrFail(decrypt($id));
        $this->authorize('delete', $coa, ChartAccount::class);
        
        $coa->delete();

        return redirect()
            ->route('portal.chart-accounts.index')
            ->withSuccess("Successfully updated chart of account");
    }
}
