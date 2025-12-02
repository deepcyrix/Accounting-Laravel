<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ChartAccountFormRequest;
use App\Models\Core\ChartAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ChartAccountConfiguationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', ChartAccount::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => 'Chart Of Account Configurations'],
        ];
        $search = $request->get('search', '');
        $filter = $request->get('filter'); // Asset, Liability, etc.

         // Fetch root-level parents
        $roots = ChartAccount::whereIsRoot()
            ->organizationWide()
            ->orderBy('_lft')
            ->get();

        $tree = ChartAccount::defaultOrder()
            ->with([
                'descendants',
                'ancestors'
            ])
            ->organizationWide()
            ->search($search)
            ->get()
            ->toFlatTree();


        if ($filter) {
            $tree = collect($tree)->filter(function ($acc) use ($filter) {
                return optional($acc->ancestors->first())->label_name === $filter;
            });
        }

        $chart_accounts = CollectionHelper::paginate($tree, 25);

        $maxLevels = 0;

        $chart_accounts->transform(function ($acc) use (&$maxLevels) {
            $levels = $acc->ancestors->pluck('label_name')->toArray();
            $levels[] = $acc->label_name; // include self as last level

            $acc->level_columns = $levels;

            $maxLevels = max($maxLevels, count($levels));

            return $acc;
        });

        return view(
            'portal.organization.chart-account-configurations.index',
            [
                'breadcrumbs' => $breadcrumbs,
                'search' => $search,
                'chart_accounts' => $chart_accounts,
                'filter' => $filter,
                'roots' => $roots,
                'maxLevels' => $maxLevels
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
            ->route('portal.organization.chart-accounts.index')
            ->withSuccess("Successfully created chart of account");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ChartAccountFormRequest $request, $id)
    {
        $entry = ChartAccount::findOrFail(decrypt($id));
        $this->authorize('update', $entry, ChartAccount::class);

        if ($entry->parent_id == null) {
            throw ValidationException::withMessages(['message' => 'Invalid Account group, Root group account cannot be edit']);
        }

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
            ->route('portal.organization.chart-accounts.index')
            ->withSuccess("Successfully updated chart of account");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $coa = ChartAccount::findOrFail(decrypt($id));
        $this->authorize('delete', $coa, ChartAccount::class);
        if ($coa->parent_id == null) {
            throw ValidationException::withMessages(['message' => 'Invalid Account group, Root group account cannot be deleted']);
        }

        $coa->delete();

        return redirect()
            ->route('portal.organization.chart-accounts.index')
            ->withSuccess("Successfully updated chart of account");
    }

    public function archives(Request $request)
    {
        $this->authorize('view-any', ChartAccount::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['link' => route('portal.organization.chart-accounts.index'), 'name' => 'Chart Of Account Configurations'],
            ['name' => 'Archives']
        ];
        $search = $request->get('search', '');
        $filter = $request->get('filter'); // Asset, Liability, etc.

         // Fetch root-level parents
        $roots = ChartAccount::whereIsRoot()
            ->organizationWide()
            ->orderBy('_lft')
            ->get();

        $tree = ChartAccount::defaultOrder()
            ->with([
                'descendants',
                'ancestors'
            ])
            ->onlyTrashed()
            ->organizationWide()
            ->search($search)
            ->get()
            ->toFlatTree();


        if ($filter) {
            $tree = collect($tree)->filter(function ($acc) use ($filter) {
                return optional($acc->ancestors->first())->label_name === $filter;
            });
        }

        $chart_accounts = CollectionHelper::paginate($tree, 25);

        $maxLevels = 0;

        $chart_accounts->transform(function ($acc) use (&$maxLevels) {
            $levels = $acc->ancestors->pluck('label_name')->toArray();
            $levels[] = $acc->label_name; // include self as last level

            $acc->level_columns = $levels;

            $maxLevels = max($maxLevels, count($levels));

            return $acc;
        });

        return view(
            'portal.organization.chart-account-configurations.archives',
            [
                'breadcrumbs' => $breadcrumbs,
                'search' => $search,
                'chart_accounts' => $chart_accounts,
                'filter' => $filter,
                'roots' => $roots,
                'maxLevels' => $maxLevels
            ]
        );
    }

    public function restore(Request $request, $cipher)
    {
        $coa = ChartAccount::withTrashed()->findOrFail(decrypt($cipher));
        $this->authorize('restore', $coa, ChartAccount::class);
        
        $coa->restore();

        return redirect()
            ->route('portal.organization.chart-accounts.archives', array_merge(request()->all()))
            ->withSuccess("Successfully updated chart of account");
    }


}
