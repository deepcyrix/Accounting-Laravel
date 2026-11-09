<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Core\ChartAccountBatchSaveRequest;
use App\Http\Requests\Core\ChartAccountFormRequest;
use App\Http\Requests\Core\ChartAccountMoveRequest;
use App\Models\Core\ChartAccount;
use App\Services\Core\ChartAccount\AccountService;
use App\Services\Core\ChartAccount\BatchSaveService;
use App\Services\Core\ChartAccount\FormDataService;
use Illuminate\Http\Request;

class ChartAccountConfiguationController extends Controller
{
    public function __construct(
        protected FormDataService $formDataService,
        protected AccountService $accountService,
    ) {}

    /**
     * One screen that adds, renames, moves and archives account groups.
     */
    public function modify(Request $request)
    {
        $this->authorize('view-any', ChartAccount::class);

        $selectedAccount = null;

        if ($request->filled('account')) {
            try {
                $selectedAccount = ChartAccount::organizationWide()->find(decrypt($request->query('account')));
            } catch (\Throwable $e) {
                $selectedAccount = null;
            }
        }

        return view(
            'portal.organization.chart-account-configurations.modify',
            $this->formDataService->modifyData(
                isMasterList: false,
                breadcrumbs: [
                    ['link' => '/', 'name' => 'Home'],
                    ['name' => 'Organization'],
                    ['link' => route('portal.organization.chart-accounts.index'), 'name' => 'Chart Of Account Configurations'],
                    ['name' => 'Modify Accounts'],
                ],
                selectedAccount: $selectedAccount,
                saveRoute: 'portal.organization.chart-accounts.save-changes',
                indexRoute: 'portal.organization.chart-accounts.index',
                canCreate: $request->user()->can('create', ChartAccount::class),
                canUpdate: $request->user()->can('update', new ChartAccount),
                canDelete: $request->user()->can('delete', new ChartAccount),
            )
        );
    }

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
                'ancestors',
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
                'maxLevels' => $maxLevels,
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ChartAccountFormRequest $request)
    {
        $this->authorize('create', ChartAccount::class);

        $parent = ChartAccount::organizationWide()->findOrFail($request->validated()['parent_id']);
        $account = $this->accountService->create($request->validated(), $parent, isMasterList: false);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $account->id,
                'encrypted_id' => encrypt($account->id),
                'message' => 'Account group created.',
            ]);
        }

        return redirect()->route('portal.organization.chart-accounts.index')
            ->withSuccess('Successfully created chart of account group');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ChartAccountFormRequest $request, $id)
    {
        $entry = ChartAccount::organizationWide()->findOrFail(decrypt($id));
        $this->authorize('update', $entry);

        $this->accountService->update($entry, $request->validated(), isMasterList: false);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $entry->id,
                'encrypted_id' => encrypt($entry->id),
                'message' => 'Account group updated.',
            ]);
        }

        return redirect()->route('portal.organization.chart-accounts.index')
            ->withSuccess('Successfully updated chart of account group');
    }

    /**
     * Move one or more account groups (with their subtrees) under a destination.
     */
    public function move(ChartAccountMoveRequest $request)
    {
        $this->authorize('update', new ChartAccount);

        $parent = ChartAccount::organizationWide()->findOrFail($request->validated()['parent_id']);
        $moved = $this->accountService->move($request->validated()['ids'], $parent, isMasterList: false);

        return response()->json([
            'message' => $moved.' '.str('account group')->plural($moved).' moved.',
            'moved' => $moved,
        ]);
    }

    public function saveChanges(ChartAccountBatchSaveRequest $request, BatchSaveService $batchSaveService)
    {
        $batchSaveService->save($request->validated(), isMasterList: false);

        return response()->json(['message' => 'Changes saved.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $coa = ChartAccount::organizationWide()->findOrFail(decrypt($id));
        $this->authorize('delete', $coa);

        $this->accountService->delete($coa, isMasterList: false);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $coa->id,
                'encrypted_id' => encrypt($coa->id),
                'message' => 'Account group archived.',
            ]);
        }

        return redirect()->route('portal.organization.chart-accounts.index')
            ->withSuccess('Successfully archived chart of account group');
    }

    public function archives(Request $request)
    {
        $this->authorize('view-any', ChartAccount::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['link' => route('portal.organization.chart-accounts.index'), 'name' => 'Chart Of Account Configurations'],
            ['name' => 'Archives'],
        ];
        $search = $request->get('search', '');
        $filter = $request->get('filter'); // Asset, Liability, etc.

        // Fetch root-level parents
        $roots = ChartAccount::whereIsRoot()
            ->organizationWide()
            ->orderBy('_lft')
            ->get();

        // NOTE: do NOT call toFlatTree() here. It flattens starting from the
        // single parent of the node with the least _lft, so archived rows
        // scattered under other parents/roots are silently dropped.
        // defaultOrder() already returns the trashed rows in nested-set order.
        $tree = ChartAccount::defaultOrder()
            ->with([
                'descendants',
                'ancestors',
            ])
            ->onlyTrashed()
            ->organizationWide()
            ->search($search)
            ->get();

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
                'maxLevels' => $maxLevels,
            ]
        );
    }

    /**
     * Restore one or more archived account groups.
     */
    public function batchRestore(Request $request)
    {
        $this->authorize('view-any', ChartAccount::class);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ]);

        $ids = collect($validated['ids'])
            ->map(function (string $id) {
                try {
                    return decrypt($id);
                } catch (\Throwable $e) {
                    return null;
                }
            })
            ->filter()
            ->values();

        $restored = ChartAccount::withTrashed()
            ->organizationWide()
            ->whereIn('id', $ids)
            ->get()
            ->each(function (ChartAccount $account) {
                $this->authorize('restore', $account);
                $account->restore();
            })
            ->count();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $restored.' '.str('account group')->plural($restored).' restored.',
                'restored' => $restored,
            ]);
        }

        return redirect()
            ->route('portal.organization.chart-accounts.archives', $request->only(['search', 'filter']))
            ->withSuccess("Successfully restored {$restored} account group(s)");
    }

    public function restore(Request $request, $cipher)
    {
        $coa = ChartAccount::withTrashed()->findOrFail(decrypt($cipher));
        $this->authorize('restore', $coa, ChartAccount::class);

        $coa->restore();

        return redirect()
            ->route('portal.organization.chart-accounts.archives', array_merge(request()->all()))
            ->withSuccess('Successfully updated chart of account');
    }
}
