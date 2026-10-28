<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\BudgetAllocationExport;
use App\Exports\Outflows\BudgetAllocationReconExport;
use App\Exports\Outflows\Zip\BudgetAllocationZipExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\AllocationStoreRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\Outflows\AttachPrfRequest;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessExportZip;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\StatusFlag;
use App\Models\Outflows\AllocationItem;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Outflows\PaymentRequest;
use App\Services\PdfCacheManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\LaravelPdf\Facades\Pdf;

class BudgetAllocationController extends Controller
{
    private $moduleClass = BudgetAllocation::class;

    private $kbModulePlural = 'budget-allocations';

    private $ucModulePlural;

    private $ucModuleSingle;

    public function __construct()
    {
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? "outflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userside.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];

        $listedStatus = listStatuses('budget-allocations', null);

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $allocations = BudgetAllocationPeriod::organizationWide()
            ->with([
                'vendor',
                'creator',
                'project',
            ])
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->bankReconStatus($request->get('recon_status'))
            // ->journalEntryFilter($request->has_journal_entry, 'grand_total')
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
            ->search($search)
            ->latest();

        $allocations = setSessionDateRangePaginate($request, 'allocations', $allocations, 'start_date');

        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'allocations', 'search', 'listedStatus')
        );
    }

    public function create($type)
    {
        $frequencies = [
            'onetime' => 'create-onetime',
            'daily' => 'create-daily',
            'weekly' => 'create-weekly',
            'monthly' => 'create-monthly',
            'quarterly' => 'create-quarterly',
            'yearly' => 'create-yearly',
            'custom' => 'create',
        ];

        if (! array_key_exists($type, $frequencies)) {
            abort(404); // or handle invalid types as needed
        }
        $frequency = ucfirst($type);
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $frequency $this->ucModuleSingle Entry for $organization->name"],
        ];
        $signatories = DefaultSignatory::organizationWide()
            ->typeWide($this->kbModulePlural)
            ->get()->sortBy('level');
        // $projects = Project::organizationWide()->get();

        request()->merge([
            'type' => $type
        ]);

        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'signatories')
        );
    }

    public function storePeriod($request, $startDate = null, $endDate = null, $period = null)
    {
        if ($period == null) {
            $period = new BudgetAllocationPeriod;
            $period->organization_id = auser()->active_organization_id;
            $period->creator_id = auser()->id;
            $log = "created";
        }
        else {
            $period = BudgetAllocationPeriod::where('code', decrypt($period))
                ->firstOrFail();
            $log = "updated";
        }

        $period->project_id = $request->project_id;
        $period->vendor_id = $request->vendor_id;

        $period->period = $request->frequency;
        $period->start_date = $startDate;
        $period->end_date = $endDate;
        $period->weekday = $request->weekday;
        $period->grand_total = 0;
        $period->purpose = $request->purpose;
        $period->requestor = $request->requestor;
        $period->notes = $request->notes;
        $period->organization_branch_id = $request->organization_branch_id;

        $period->save();
        tracelog($period, $log);
        createSignatories($period, $request);
        $this->setFlags($period, $request, $log);

        if ($period->project) {
            attachVendorToProject(project: $period->project, vendorId: $request->vendor_id);
        }

        return $period;
    }

    public function storeAllocation($request, $approxDate, $parent_period, $startDate = null, $endDate = null, ?array $block = null)
    {
        // 1. Try to find the existing entry: by submitted id first (custom re-dating),
        //    else by date as today.
        $ba = null;

        if ($block !== null && ! empty($block['id'])) {
            $ba = BudgetAllocation::where('budget_allocation_period_id', $parent_period->id)
                ->withTrashed()
                ->where('id', $block['id'])
                ->first();
        }

        if (! $ba) {
            $ba = BudgetAllocation::where('budget_allocation_period_id', $parent_period->id)
                ->withTrashed()
                ->where('approx_date', $approxDate->format('Y-m-d'))
                ->first();
        }

        if (!$ba) {
            $ba = new $this->moduleClass();
            $ba->organization_id = auser()->active_organization_id;
            $ba->creator_id = auser()->id;
            $log = 'created';
        } else {
            $log = 'updated';
        }

        // 2. Fill attributes
        $ba->project_id = $request->project_id;
        $ba->payee_id = $request->vendor_id;
        $ba->budget_allocation_period_id = $parent_period->id;
        $ba->requestor = $request->requestor;
        $ba->purpose = $request->purpose;
        $ba->request_date = $request->request_date;
        $ba->frequency = $request->frequency;
        $ba->approx_date = $approxDate;
        $ba->start_date = $startDate;
        $ba->end_date = $endDate;
        $ba->notes = $request->notes;
        $ba->organization_branch_id = $request->organization_branch_id;

        // Per-block values override the shared request for custom frequency.
        if ($block !== null) {
            $ba->total_amt = collect($block['items'] ?? [])->sum(function ($item) {
                return floatval(str_replace(',', '', $item['budget_amt'] ?? 0));
            });
        } else {
            $ba->total_amt = $request->total_amt_breakdown_inp;
        }

        $ba->save();
        tracelog($ba, $log);
        createSignatories($ba, $request);
        $this->setFlags($ba, $request, $log);

        // 3. Handle allocation items
        if ($block !== null) {
            $allocationItems = collect($block['items'] ?? [])->map(fn ($i) => (object) $i);
        } else {
            $allocationItems = collect(json_decode($request->so_lines));
        }

        $existingIds = [];

        if ($allocationItems->isNotEmpty()) {
            foreach ($allocationItems as $oi) {
                $oii = AllocationItem::updateOrCreate(
                    ['id' => $oi->id ?? null], // only updates if id is provided
                    [
                        'organization_id' => auser()->active_organization_id,
                        'budget_allocation_id' => $ba->id,
                        'allocation_item' => $oi->budget_item,
                        'approx_amt' => $oi->budget_amt,
                    ]
                );
                $existingIds[] = $oii->id;
            }

            // delete items that are not in the new payload
            AllocationItem::where('budget_allocation_id', $ba->id)
                ->whereNotIn('id', $existingIds)
                ->delete();
        }

        return $ba;
    }

    public function store(AllocationStoreRequest $request)
    {
        $this->authorize('create', $this->moduleClass);

        if ($request->frequency !== 'custom') {
            $isValidJson = Str::isJson($request->so_lines);
            if (! $isValidJson) {
                return redirect()->back()
                    ->withDanger("$this->ucModuleSingle items contain invalid format");
            }
        }

        DB::beginTransaction();

        try {

            // Check if request_date is within range_date if provided
            $startDate = null;
            $endDate = null;
            $approxDate = Carbon::now()->format('Y-m-d');
            if (! empty($request->range_date)) {
                $rangeParts = getRangePeriod($request->range_date);
                $startDate = Carbon::parse($rangeParts[0]);
                $endDate = Carbon::parse($rangeParts[1]);

                $approxDate = $startDate;

                if (! $approxDate->between($startDate, $endDate)) {
                    return redirect()->back()
                        ->withDanger('Expected date should be within the range date.');
                }
            }

            if (! empty($request->approx_date)) {
                $approxDate = Carbon::parse($request->approx_date);
            }

            switch ($request->frequency) {
                case 'onetime':
                    $parent_period = $this->storePeriod(
                        $request,
                        $request->request_date,
                        $approxDate
                    );
                    $this->storeAllocation($request, $approxDate, $parent_period);
                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'daily':
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $interval = $startDate->diffInDays($endDate);
                    $entriesCount = $interval + 1;

                    for ($i = 0; $i < $entriesCount; $i++) {
                        $currentDate = $startDate->copy()->addDays($i);
                        $this->storeAllocation($request, $currentDate, $parent_period ,$startDate, $endDate);
                    }
                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'weekly':
                    $currentDate = $startDate->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $selectedWeekday = $request->weekday;

                    while ($currentDate->lte($endDate)) {
                        if ($currentDate->format('N') == $selectedWeekday) {
                            $this->storeAllocation($request, $currentDate, $parent_period , $startDate, $endDate);
                        }
                        $currentDate->addDay();
                    }

                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'monthly':
                    $currentDate = $startDate->copy();
                    $requestDate = Carbon::parse($request->request_date)->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $selectedDay = $requestDate->day;

                    while ($currentDate->lte($endDate)) {
                        $targetDate = $currentDate->copy()->day(
                            min($selectedDay, $currentDate->daysInMonth) // handles months with < 31 days
                        );

                        // if ($currentDate->day === $selectedDay) {
                        if ($targetDate->between($startDate, $endDate)) {
                            $this->storeAllocation(
                                $request,
                                $currentDate,
                                $parent_period,
                                $startDate,
                                $endDate
                            );
                        }
                        $currentDate->addMonth();
                    }
                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'quarterly':
                    $approxDate = $startDate->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $recurrences = getQuarterlyRecurrences($startDate, $endDate, $approxDate);
                    foreach ($recurrences as $recurrence) {
                        $carbon_recurrence = Carbon::parse($recurrence);
                        $this->storeAllocation($request, $carbon_recurrence, $parent_period,$startDate, $endDate);
                    }
                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'yearly':
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $startYear = Carbon::parse($startDate)->year;
                    $endYear = Carbon::parse($endDate)->year;
                    $approxDate = Carbon::parse($request->request_date)->copy();
                    $currentDate = Carbon::parse($approxDate)->setYear($startYear);

                    while ($currentDate->year <= $endYear) {
                        $this->storeAllocation($request, $currentDate, $parent_period, $startDate, $endDate);
                        $currentDate->addYear();
                    }
                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'custom':
                    $blocks = json_decode($request->entries, true) ?: [];
                    $dates  = collect($blocks)->pluck('date')->map(fn ($d) => Carbon::parse($d))->sort()->values();
                    $rangeStart = $dates->first();
                    $rangeEnd   = $dates->last();

                    $parent_period = $this->storePeriod($request, $rangeStart, $rangeEnd);

                    foreach ($blocks as $block) {
                        $this->storeAllocation(
                            $request,
                            Carbon::parse($block['date']),
                            $parent_period,
                            $rangeStart,
                            $rangeEnd,
                            $block
                        );
                    }

                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();
                    break;
                default:
                    break;
            }
            DB::commit();

            return redirect()
                ->route($this->getReturnPath('showPeriod'), encrypt($parent_period->code))
                ->withSuccess("$this->ucModuleSingle entries created!");
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error(
                "Budget Allocation Store Transaction Error: {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );
            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while creating the entry. No changes were saved. Please contact your system administrator.");
        }

    }

    public function destroy($id)
    {
        $allocation = BudgetAllocationPeriod::organizationWide()
            ->where('id', $id)->firstOrFail();
        // $this->authorize('delete', $allocation, $this->moduleClass);
        $allocation->delete();
        tracelog($allocation, 'deleted');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $bulkids = array_filter(explode(',', $request->bulkids));
        $modelType = $request->get('model_type', 'period');

        if ($modelType === 'allocation') {
            // Delete BudgetAllocation models
            $allocations = BudgetAllocation::find($bulkids);
            foreach ($allocations as $ba) {
                $ba->delete();
                tracelog($ba, 'deleted');
            }
        } elseif ($modelType === 'mixed') {
            // Mixed selection of Periods and Allocations is not allowed for batch delete.
            throw ValidationException::withMessages([
                'message' => 'Batch delete failed: mixed selection detected. Please select only Budget Allocation Periods OR Budget Allocations, not both.'
            ]);
        } else {
            // Default: delete BudgetAllocationPeriod models
            $allocations = BudgetAllocationPeriod::find($bulkids);
            foreach ($allocations as $ba) {
                $ba->delete();
                tracelog($ba, 'deleted');
            }
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess('Selected entries have been deleted!');
    }


    public function showPeriod(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $period = BudgetAllocationPeriod::where('code', $decipher)
            ->with(['budgetAllocations' => function ($query) {
                $query->orderBy('approx_date', 'asc'); // or 'desc' if needed
            }])
            ->firstOrFail();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            [
                'link' => route($this->getReturnPath('index')),
                'name' => $this->ucModulePlural,
            ],
            ['link' => route($this->getReturnPath('showPeriod'), encrypt($period->code)), 'name' => "$this->ucModuleSingle details"],
        ];

        $activities = Activity::where('subject_type', BudgetAllocationPeriod::class)
            ->where('subject_id', $period->id)->get();

        return view(
            $this->getReturnPath('show-period', 1),
            compact(
                'breadcrumbs',
                'organization',
                'period',
                'activities',
                'cipher'
            )
        );

    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $allocation = $this->moduleClass::organizationWide()
            ->with([
                'paymentRequests',
                'bankTransactions',
            ])
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('view', $allocation, $this->moduleClass);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            [
                'link' => route($this->getReturnPath('index')),
                'name' => $this->ucModulePlural,
            ],
            ['link' => route($this->getReturnPath('show'), encrypt($allocation->code)), 'name' => "$this->ucModuleSingle details"],
        ];

        if ($allocation->signatories->count() > 0) {
            $signatories = $allocation->signatories->sortBy('level');
        } else {
            $signatories = DefaultSignatory::organizationWide()
                ->typeWide($this->kbModulePlural)->get()->sortBy('level');
        }
        $activities = Activity::where('subject_type', $this->moduleClass)
            ->where('subject_id', $allocation->id)->get();

        $statuses = listStatuses($this->kbModulePlural, $allocation);

        $paymentRequests = PaymentRequest::organizationWide()
            // ->where('mop', $this->mop)
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Approved');
            })
            ->orderBy('created_at','desc')
            ->get();

        return view(
            $this->getReturnPath('show', 1),
            compact(
                'breadcrumbs',
                'organization',
                'signatories',
                'allocation',
                'activities',
                'statuses',
                'paymentRequests',
                'cipher'
            )
        );
    }

    public function submit(Request $request, $cipher)
    {
        $ba = BudgetAllocationPeriod::whereCode(decrypt($cipher))->firstOrFail();
        if ($ba) {
            $this->setFlags($ba, $request, 'updated');
            tracelog($ba, 'approved');
            // Notification::send($ba->creator, new StatusChangedNotification($ba));
            $budget_allocations = $ba->budgetAllocations;
            foreach ($budget_allocations as $allocation) {
                $this->setFlags($allocation, $request, 'updated');
                $allocation->approved();
                // $allocation->approvedChild();
            }
        }

        return redirect()
            ->route($this->getReturnPath('showPeriod'), $cipher)
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for printing.");
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            [
                'link' => route($this->getReturnPath('index')),
                'name' => $this->ucModulePlural,
            ],
            ['name' => "$this->ucModuleSingle Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $allocations = BudgetAllocationPeriod::organizationWide()
            // ->onlyTrashed()
            ->withTrashed()
            ->sortable()
            ->search($search)
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
            ->where(function ($query) {
                $query->onlyTrashed() // periods that are deleted
                    ->orWhereHas('budgetAllocations', function ($sub) {
                        $sub->onlyTrashed(); // periods that have deleted allocations
                    })
                    ;
            })
            ->latest();

        $allocations = setSessionDateRangePaginate($request, 'allocations', $allocations, 'start_date');

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'allocations')
        );
    }

    public function forceDelete($id)
    {
        $allocation = BudgetAllocationPeriod::organizationWide()
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
        $this->authorize('force-delete', $allocation, $this->moduleClass);
        $allocation->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocationPeriod::withTrashed()->find($bulkids);
        foreach ($allocations as $order) {
            $order->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $ba = BudgetAllocationPeriod::organizationWide()->withTrashed()->find($id);
        // $this->authorize('restore', $ba, $this->moduleClass);
        $ba->restore();
        tracelog($ba, 'restored');

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocationPeriod::withTrashed()->find($bulkids);
        foreach ($allocations as $ba) {
            $ba->restore();
            tracelog($ba, 'restored');
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been restored!');
    }

    public function edit($cipher, $type)
    {
        $frequencies = [
            'onetime' => 'edit-onetime',
            'daily' => 'edit-daily',
            'weekly' => 'edit-weekly',
            'monthly' => 'edit-monthly',
            'quarterly' => 'edit-quarterly',
            'yearly' => 'edit-yearly',
            'custom' => 'edit',
        ];

        if (! array_key_exists($type, $frequencies)) {
            abort(404); // or handle invalid types as needed
        }
        $frequency = ucfirst($type);

        $organization = $this->getOrganization();
        $ba = BudgetAllocationPeriod::with([
                'budgetAllocations',
                'budgetAllocations.allocationItems',
            ])
            ->whereCode(decrypt($cipher))
            ->firstOrFail();
        // $this->authorize('update', $ba, $this->moduleClass);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            [
                'link' => route($this->getReturnPath('index')),
                'name' => $this->ucModulePlural,
            ],
            ['name' => "Edit $this->ucModuleSingle Entry for $organization->name #$ba->code"],
        ];

        request()->merge([
            'frequency' => $type
        ]);

        return view(
            $this->getReturnPath('edit', 1),
            compact('breadcrumbs', 'organization', 'ba')
        );
    }

    public function update(AllocationStoreRequest $request, $cipher)
    {
        if ($request->frequency !== 'custom') {
            $isValidJson = Str::isJson($request->so_lines);
            if (! $isValidJson) {
                return redirect()->back()
                    ->withDanger("$this->ucModuleSingle items contain invalid format");
            }
        }

        DB::beginTransaction();

        try {

            // Check if request_date is within range_date if provided
            $startDate = null;
            $endDate = null;
            $approxDate = Carbon::now()->format('Y-m-d');
            if (! empty($request->range_date)) {
                $rangeParts = getRangePeriod($request->range_date);
                $startDate = Carbon::parse($rangeParts[0]);
                $endDate = Carbon::parse($rangeParts[1]);

                $approxDate = $startDate;

                if (! $approxDate->between($startDate, $endDate)) {
                    return redirect()->back()
                        ->withDanger('Expected date should be within the range date.');
                }
            }

            if (! empty($request->approx_date)) {
                $approxDate = Carbon::parse($request->approx_date);
            }

            switch ($request->frequency) {
                case 'onetime':
                    $parent_period = $this->storePeriod(
                        $request,
                        $request->request_date,
                        $approxDate,
                        $cipher
                    );
                    $allocation = $this->storeAllocation($request, $approxDate, $parent_period);

                    $parent_period->budgetAllocations()
                        ->whereNotIn('id', [$allocation->id])
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'daily':
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher
                    );
                    $interval = $startDate->diffInDays($endDate);
                    $entriesCount = $interval + 1;

                    $validAllocations = [];
                    for ($i = 0; $i < $entriesCount; $i++) {
                        $currentDate = $startDate->copy()->addDays($i);
                        $allocation = $this->storeAllocation($request, $currentDate, $parent_period ,$startDate, $endDate);
                        $validAllocations[] = $allocation->id;
                    }

                    $parent_period->budgetAllocations()
                        ->whereNotIn('id', $validAllocations)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'weekly':
                    $currentDate = $startDate->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher,
                    );
                    $selectedWeekday = $request->weekday;

                    $validAllocations = [];
                    while ($currentDate->lte($endDate)) {
                        if ($currentDate->format('N') == $selectedWeekday) {
                            $allocation = $this->storeAllocation(
                                $request,
                                $currentDate,
                                $parent_period ,
                                $startDate,
                                $endDate
                            );
                            $validAllocations[] = $allocation->id;
                        }
                        $currentDate->addDay();
                    }

                    $parent_period->budgetAllocations()
                        ->whereNotIn('id', $validAllocations)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'monthly':
                    $currentDate = $startDate->copy();
                    $requestDate = Carbon::parse($request->request_date)->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher
                    );
                    $selectedDay = $requestDate->day;

                    $validAllocations = [];
                    while ($currentDate->lte($endDate)) {
                        $targetDate = $currentDate->copy()->day(
                            min($selectedDay, $currentDate->daysInMonth) // handles months with < 31 days
                        );

                        // if ($currentDate->day === $selectedDay) {
                        if ($targetDate->between($startDate, $endDate)) {
                            $allocation = $this->storeAllocation(
                                $request,
                                $targetDate,
                                $parent_period,
                                $startDate,
                                $endDate
                            );
                            $validAllocations[] = $allocation->id;
                        }
                        $currentDate->addMonthNoOverflow();
                    }

                    $parent_period->budgetAllocations()
                        ->whereNotIn('id', $validAllocations)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'quarterly':
                    $approxDate = $startDate->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher
                    );
                    $recurrences = getQuarterlyRecurrences($startDate, $endDate, $approxDate);
                    $validAllocations = [];
                    foreach ($recurrences as $recurrence) {
                        $carbon_recurrence = Carbon::parse($recurrence);
                        $allocation = $this->storeAllocation($request, $carbon_recurrence, $parent_period,$startDate, $endDate);
                        $validAllocations[] = $allocation->id;
                    }

                    $parent_period->budgetAllocations()
                        ->whereNotIn('id', $validAllocations)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'yearly':
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher
                    );
                    $startYear = Carbon::parse($startDate)->year;
                    $endYear = Carbon::parse($endDate)->year;
                    $approxDate = Carbon::parse($request->request_date)->copy();
                    $currentDate = Carbon::parse($approxDate)->setYear($startYear);

                    $validAllocations = [];
                    while ($currentDate->year <= $endYear) {
                        $allocation = $this->storeAllocation($request, $currentDate, $parent_period, $startDate, $endDate);
                        $validAllocations[] = $allocation->id;
                        $currentDate->addYear();
                    }

                    $parent_period->budgetAllocations()
                        ->whereNotIn('id', $validAllocations)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'custom':
                    $blocks = json_decode($request->entries, true) ?: [];
                    $dates  = collect($blocks)->pluck('date')->map(fn ($d) => Carbon::parse($d))->sort()->values();
                    $rangeStart = $dates->first();
                    $rangeEnd   = $dates->last();

                    $parent_period = $this->storePeriod($request, $rangeStart, $rangeEnd, $cipher);

                    $validAllocations = [];
                    foreach ($blocks as $block) {
                        $allocation = $this->storeAllocation(
                            $request,
                            Carbon::parse($block['date']),
                            $parent_period,
                            $rangeStart,
                            $rangeEnd,
                            $block
                        );
                        $validAllocations[] = $allocation->id;
                    }

                    $parent_period->budgetAllocations()
                        ->whereNotIn('id', $validAllocations)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->budgetAllocations()->sum('total_amt');
                    $parent_period->saveQuietly();

                    break;
                default:
                    break;
            }
            DB::commit();

            return redirect()
                ->route($this->getReturnPath('showPeriod'), encrypt($parent_period->code))
                ->withSuccess("$this->ucModuleSingle entries created!");
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error(
                "Budget Allocation Update Transaction Error: {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );
            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while updating the entry. No changes were saved. Please contact your system administrator.");
        }

    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        $startDate = '';
        $endDate = '';
        if ($request->daterange) {
            $ranges = explode(' - ', $request->daterange);
            $startDate = Carbon::createFromFormat('m/d/Y', $ranges[0])->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', $ranges[1])->endOfDay();
        }

        $startdate = $startDate;
        $enddate = $endDate;
        $search = $request->get('search', '');

        $status = $request->get('status', '');

        $exportClass = new BudgetAllocationExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $status,
            $request->get('recon_status')
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function exportBankRecon(ExportRequest $request)
    {
        $organization = auser()->organization;

        // Filter
        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');
        $search = $request->get('search', '');

        $status = $request->get('status', '');

        $exportClass = new BudgetAllocationReconExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $status
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function attachPrf(AttachPrfRequest $request, $cipher)
    {
        $allocation = $this->moduleClass::organizationWide()
                ->with('bankTransactions')
                ->whereCode(decrypt($cipher))
                ->lockForUpdate()->firstOrFail();

        $paymentRequest = PaymentRequest::whereCode(decrypt($request->payment_request))->firstOrFail();

        $remaining_balance = $paymentRequest->total_amt - $paymentRequest->relatedManyToMany()->sum('pivot.amount');

        // Prevent duplicate attach: check if already exists in pivot
        $alreadyAttached = $allocation
            ->paymentRequests() // assuming the reverse side is defined
            ->where('payment_requests.id', $paymentRequest->id)
            ->exists();

        if ($alreadyAttached) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withWarning("This $this->ucModuleSingle is already attached to the selected Payment Request.");
        }
        if ($request->amount_allocate > $remaining_balance) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withWarning("$this->ucModuleSingle amount exceeded the Remaining amount to be attached.");
        }

        if (($allocation->paymentRequests->sum('pivot.amount') + floatval($request->amount_allocate)) < floatval($allocation->total_amt)) {

        } else {
            $allocation->processed_date = date('Y-m-d H:i:s');
            $allocation->save();
            $request->merge([
                'status' => 'payment_request_initiated',
                'transaction_date' => $allocation->processed_date
            ]);

            $this->setflags($allocation, $request, '');
        }


        $allocation->paymentRequests()->attach($paymentRequest->id, [
            'amount' => $request->amount_allocate ?? $allocation->total_amt
        ]);
        // MorphObserver.php
        $allocation->approvedChild();

        $prBranch = $paymentRequest->organizationBranch?->branch_code;
        $allocationBranch = $allocation->organizationBranch?->branch_code;

        $redirect = redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been attached to a Payment Request.");

        if ($prBranch && $allocationBranch && $prBranch !== $allocationBranch) {
            $redirect->withWarning(
                "Linked PR {$paymentRequest->code} is on branch {$prBranch} while this $this->ucModuleSingle is branch {$allocationBranch}."
            );
        }

        return $redirect;
    }

    public function exportZip(ExportRequest $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $this->validate($request, [
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries..',
        ]);
        $organization = auser()->organization;
        $modelType = $request->model_type ?? 'period';

        $bulkids = explode(',', $request->bulkids);
        $entitiesIds = [];

        // If specific IDs are provided (for checked items), use them
        if ($request->has('bulkids')) {
            $entitiesIds = $bulkids;
        }

        if ($modelType === 'allocation') {

            $model_type = 'allocation';
        } elseif ($modelType === 'mixed') {
            // Mixed selection of Periods and Allocations is not allowed for batch delete.
            throw ValidationException::withMessages([
                'message' => 'Batch export failed: mixed selection detected. Please select only Budget Allocation Periods OR Budget Allocations, not both.'
            ]);
        } else {
            $model_type = 'period';
        }

        $exportClass = new BudgetAllocationZipExport(
            $organization->id,
            $entitiesIds,
            $model_type
        );

        ProcessExportZip::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_pdf_zip_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your ZIP export has begun and will be processed in background.');
    }

    protected function preparePdf($cipher)
    {
        $organization = $this->getOrganization();
        $allocation = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $documentView = "portal.outflows.{$this->kbModulePlural}.document";

        return compact('organization', 'allocation', 'documentView');
    }

    /**
     * Generate PDF content for a budget allocation
     */
    private function generatePdfContent($cipher)
    {
        $data = $this->preparePdf($cipher);

        // Create temporary file path
        $tempPdfPath = tempnam(sys_get_temp_dir(), 'pdf_');

        try {
            // Generate and save PDF to temporary location
            Pdf::view('_partials.displays.pdf-generation-template', $data)
                ->format('legal')
                ->margins(5, 5, 5, 5)
                ->save($tempPdfPath);

            // Read the PDF content
            $pdfContent = file_get_contents($tempPdfPath);

            return $pdfContent;
        } catch(\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error generating PDF for Budget Allocation {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            throw new \RuntimeException('PDF_GENERATION_FAILED');

        } finally {
            // Clean up temporary file
            if (file_exists($tempPdfPath)) {
                unlink($tempPdfPath);
            }
        }
    }

    public function viewPdf(Request $request, $cipher)
    {
        $allocation = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $cacheKey = PdfCacheManager::getCacheKey($allocation->id, $allocation->updated_at);

        // Get or generate cached PDF
        $pdfPath = PdfCacheManager::getOrGenerate($allocation->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher));

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Budget_Allocation-' . $allocation->code . '.pdf"',
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $allocation = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $cacheKey = PdfCacheManager::getCacheKey($allocation->id, $allocation->updated_at);

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($allocation->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->download($pdfPath, "Budget_Allocation-{$allocation->code}.pdf");
    }

    public function printPdf($cipher)
    {
        $allocation = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $cacheKey = PdfCacheManager::getCacheKey($allocation->id, $allocation->updated_at);

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($allocation->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Budget_Allocation-' . $allocation->code . '.pdf"',
        ]);
    }

    private function setFlags($module, $request, $action)
    {
        if ($request->status == 'draft') {
            $status = new StatusFlag([
                'name' => 'Draft',
                'remarks' => "$this->ucModuleSingle draft $action",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, "draft $action");
        }
        else if ($request->status == 'active') {
            $status = new StatusFlag([
                'name' => 'Active',
                'remarks' => "$this->ucModuleSingle save as active",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, 'save as active');
        }
        else if ($request->status == 'processed') {
            $status = new StatusFlag([
                'name' => 'Processed',
                'date' => $request->transaction_date,
                'remarks' => "$this->ucModuleSingle set as processed",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, 'set as processed');
        } else if ($request->status == 'payment_request_initiated') {
            $status = new StatusFlag([
                'name' => 'Payment Request Initiated',
                // 'date' => $request->transaction_date,
                'remarks' => "$this->ucModuleSingle attached to a payment request",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, 'attached to a payment request');
        } else {
            $status = new StatusFlag([
                'name' => 'None',
                'remarks' => "",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, '');
        }
    }
}
