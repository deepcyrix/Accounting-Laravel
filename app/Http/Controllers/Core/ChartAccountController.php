<?php

namespace App\Http\Controllers\Core;

use App\Exports\Core\ChartAccount\GeneralLedger;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ChartAccountFormRequest;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use App\Services\Core\ChartAccount\QueryService;
use Carbon\Carbon;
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
            ['name' => 'Chart Of Accounts'],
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

    public function show(Request $request, $cipher)
    {
        $decipher = decrypt($cipher);
        $organization = auser()->organization;

        // ==========================================================
        // Filter Request
        // ==========================================================
        if ($request->has('period_range')) {
            [$start, $end] = explode(' - ', $request->period_range);

            $start = Carbon::parse($start);
            $end   = Carbon::parse($end);
        } else {
            // Default = This Month
            $start = now()->startOfMonth();
            $end   = now()->endOfMonth();

            // pre-fill a default set range
            $request->merge([
                'period_range' => $start->format('m/d/Y') . ' - ' . $end->format('m/d/Y')
            ]);
        }

        $search = $request->search ?? '';

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $account = ChartAccount::where('code', $decipher)
            ->with([
                'ancestors',
                'journalEntryLines' => function($query) {
                    $query->whereHas('journalEntry', function($journal_query) {
                        $journal_query->whereHas('latestStatus', function($status_query) {
                            $status_query->where('name', 'Posted');
                        });
                    });
                },
            ])
            ->organizationWide()
            ->firstOrFail();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['link' => route('portal.chart-accounts.index'), 'name' => 'Chart Of Acconunts'],
            ['name' => "General Ledger - {$account->label_name}"]
        ];

        $prepareQuery = new QueryService();
        $totals = $prepareQuery->prepareShowData(
            organization_id: $organization->id,
            account: $account,
            startDate: $start,
            endDate: $end,
            search: $search,
            allCategoryIds: $allCategoryIds
        );

        return view('portal.organization.master-lists.chart-accounts.show', array_merge([
            'breadcrumbs' => $breadcrumbs,
            'startDate' => $start,
            'endDate' => $end,
            'account' => $account,
        ], $totals));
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


    public function archives(Request $request)
    {
        $this->authorize('delete-any', ChartAccount::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['link' => route('portal.chart-accounts.index'), 'name' => 'Chart Of Accounts'],
            ['name' => 'Archived Chart Of Accounts']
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
            ->onlyTrashed()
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
            ->onlyTrashed()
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
            'portal.organization.master-lists.chart-accounts.archives',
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

    public function restore(Request $request, $cipher)
    {
        $coa = ChartAccount::withTrashed()->findOrFail(decrypt($cipher));
        $this->authorize('restore', $coa, ChartAccount::class);

        $coa->restore();

        return redirect()
            ->route('portal.chart-accounts.archives', array_merge(request()->all()))
            ->withSuccess("Successfully updated chart of account");
    }

    public function export(Request $request, $cipher)
    {
        $decipher = decrypt($cipher);
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        $period_range = request()->get('period_range');

        $search = request()->get('search');

        $coa = ChartAccount::where('code', $decipher)->firstOrFail();
        $categories = request()->get('categories', []);

        $exportClass = new GeneralLedger(
            $organization->id,
            $cipher,
            $period_range,
            $search,
            $categories
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route('portal.chart-accounts.show', array_merge(['chart_account' => encrypt($coa->code)], request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

}
