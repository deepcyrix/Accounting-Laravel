<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\AllocationStoreRequest;
use App\Http\Requests\Portal\AllocationUpdateRequest;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\Outflows\AllocationItem;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Project;
use App\Models\Vendor;
use App\Notifications\StatusChangedNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Storage;

class BudgetAllocationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', BudgetAllocation::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['name' => 'Budget Allocations for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $allocations = BudgetAllocation::organizationWide()
            ->sortable()
            ->search($search)
            ->latest();

        $allocations = setSessionDateRangePaginate($request, 'allocations', $allocations, 'request_date');

        if ($request->ajax()) {
            return view('portal.outflows.budget-allocations.table', compact('allocations'));
        }

        return view('portal.outflows.budget-allocations.index', compact('breadcrumbs', 'allocations', 'search'));
    }

    public function create()
    {
        $this->authorize('create', BudgetAllocation::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.budget-allocations.index'), 'name'=>'Budget Allocations'],
            ['name'=> 'Create Budget Allocation Entry for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'budget-allocations')->get()->sortBy('level');
        $payees = Vendor::organizationWide()->get();
        $projects = Project::all();

        return view(userSide() . '.outflows.budget-allocations.create', compact('breadcrumbs', 'organization', 'payees', 'projects', 'signatories'));
    }

    public function storeAllocation($request, $approxDate, $startDate = null, $endDate = null)
    {
        if (is_numeric($request->project)) {
            $project = Project::find($request->project);
            if (!$project) {
                return redirect()->route('portal.budget-allocations.index')
                    ->withDanger('Invalid Project ID received');
            }
        } else {
            $project = Project::create([
                'name' => $request->project,
            ]);
        }

        $ba = new BudgetAllocation();
        $ba->organization_id = auser()->active_organization_id;
        $ba->creator_id = auser()->id;
        $ba->project_id = $project->id;
        $ba->payee_id = getPayee($request->payee);

        $ba->requestor = $request->requestor;
        $ba->purpose = $request->purpose;
        $ba->request_date = $request->request_date;

        $ba->frequency = $request->frequency;

        $ba->approx_date = $approxDate;
        $ba->start_date = $startDate;
        $ba->end_date = $endDate;

        $ba->total_amt = $request->total_amt_breakdown_inp;
        $ba->status = 'active';
        $ba->notes = $request->notes;
        $ba->save();
        tracelog($ba, 'created');
        createSignatories($ba, $request);

        $items = json_decode($request->so_lines);
        $count = count($items);
        if ($count > 0) {
            foreach ($items as $item) {
                $soi = new AllocationItem();
                $soi->budget_allocation_id = $ba->id;
                $soi->allocation_item = $item->budget_item;
                $soi->approx_amt = $item->budget_amt;
                $soi->organization_id = auser()->active_organization_id;
                $soi->save();
                tracelog($soi, 'created');
            }
        }
    }

    public function store(AllocationStoreRequest $request)
    {
        $this->authorize('create', BudgetAllocation::class);
        $isValidJson = Str::isJson($request->so_lines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Budget Allocation items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            // Check if approx_date is within range_date if provided
            $startDate = null;
            $endDate = null;
            if (!empty($request->approx_date) && !empty($request->range_date)) {
                $rangeParts = getRangePeriod($request->range_date);
                $startDate = Carbon::parse($rangeParts[0]);
                $endDate = Carbon::parse($rangeParts[1]);
                $approxDate = Carbon::parse($request->approx_date);

                if (!$approxDate->between($startDate, $endDate)) {
                    return redirect()->back()
                        ->with('danger', 'Expected date should be within the range date.');
                }
            }
            switch($request->frequency) {
                case 'onetime':
                    $this->storeAllocation($request, $request->approx_date);
                    break;
                case 'daily':
                    $interval = $startDate->diffInDays($endDate);
                    $entriesCount = $interval + 1;

                    for ($i = 0; $i < $entriesCount; $i++) {
                        $currentDate = $startDate->copy()->addDays($i);
                        $this->storeAllocation($request, $currentDate, $startDate, $endDate);
                    }
                    break;
                case 'weekly':
                    $currentDate = $startDate->copy();
                    $selectedWeekday = $request->weekday;
                    $x = $currentDate->addDay();

                    while ($currentDate->lte($endDate)) {
                        if ($currentDate->format('N') == $selectedWeekday) {
                            $this->storeAllocation($request, $currentDate, $startDate, $endDate);
                        }
                        $currentDate->addDay();
                    }
                    break;
                case 'monthly':
                    $currentDate = Carbon::parse($request->approx_date)->copy();
                    $selectedDay = $currentDate->day;

                    while ($currentDate->lte($endDate)) {
                        if ($currentDate->day === $selectedDay) {
                            $this->storeAllocation($request, $currentDate, $startDate, $endDate);
                        }
                        $currentDate->addMonth();
                    }
                    break;
                case 'quarterly':
                    $approxDate = Carbon::parse($request->approx_date);
                    $recurrences = getQuarterlyRecurrences($startDate, $endDate, $approxDate);
                    foreach ($recurrences as $recurrence) {
                        $this->storeAllocation($request, $recurrence, $startDate, $endDate);
                    }
                    break;
                case 'yearly':
                    $startYear = Carbon::parse($startDate)->year;
                    $endYear = Carbon::parse($endDate)->year;
                    $approxDate = Carbon::parse($request->approx_date)->copy();
                    $currentDate = Carbon::parse($approxDate)->setYear($startYear);

                    while ($currentDate->year <= $endYear) {
                        $this->storeAllocation($request, $currentDate, $startDate, $endDate);
                        $currentDate->addYear();
                    }
                    break;
                default:
                    break;
            }
            DB::commit();

            return redirect()->route('portal.budget-allocations.index')
                ->with('success', 'Budget Allocation entries created!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.budget-allocations.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $allocation = BudgetAllocation::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete', $allocation, BudgetAllocation::class);
        $allocation->delete();
        tracelog($allocation, 'deleted');

        return redirect()->route('portal.budget-allocations.index')
                ->with('success', 'Budget Allocation entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', BudgetAllocation::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocation::find($bulkids);
        foreach ($allocations as $ba) {
            $ba->delete();
            tracelog($ba, 'deleted');
        }

        return redirect()->route('portal.budget-allocations.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $allocation = BudgetAllocation::organizationWide()->whereCode(vaultout($cipher))->first();
        $this->authorize('view', $allocation, BudgetAllocation::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.budget-allocations.index'), 'name'=>'Budget Allocation Forms'],
            ['name'=>   'Budget Allocation Form details'],
        ];

        if ($allocation->signatories->count() > 0) {
            $signatories = $allocation->signatories->sortBy('level');
        } else {
            $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'budget-allocations')->get()->sortBy('level');
        }
        $activities = Activity::where('subject_type', BudgetAllocation::class)->where('subject_id', $allocation->id)->get();

        return view(userSide() . '.outflows.budget-allocations.show', compact(
            'breadcrumbs',
            'organization',
            'signatories',
            'allocation',
            'activities',
            'cipher'
        ));
    }

    public function submit($cipher)
    {
        $ba = BudgetAllocation::whereCode(vaultout($cipher))->firstOrFail();
        if ($ba && $ba->creator_id == auser()->id) {
            $ba->status = 'submitted';
            $ba->submitted_date = date('Y-m-d H:i:s');
            $ba->save();
            tracelog($ba, 'submitted');
            Notification::send($ba->creator, new StatusChangedNotification($ba));
        }

        return redirect()->route('portal.budget-allocations.show', $cipher)->withSuccess('Budget Allocation Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        DB::beginTransaction();
        try {
            $ba = BudgetAllocation::whereCode(vaultout($cipher))->firstOrFail();
            if ($ba && $ba->creator_id == auser()->id) {
                $ba->status = 'processed';
                $ba->processed_date = date('Y-m-d H:i:s');

                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $baff = $ba->attachments()->whereType('ff')->first();
                    if ($baff && Storage::disk('attachments')->exists($baff->attachment)) {
                        Storage::disk('attachments')->delete($baff->attachment);
                    }
                    $file = request()->file('entity_upload_file');
                    $filename = $ba->organization->code . '/budget-allocations/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);
                    $ba->attachments()->save($media);
                }
                $ba->save();
                DB::commit();
                tracelog($ba, 'uploaded');
                Notification::send($ba->creator, new StatusChangedNotification($ba));
            }

            return redirect()->route('portal.budget-allocations.show', $cipher)->withSuccess('Budget Allocation form file has been uploaded.');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.budget-allocations.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function approve($cipher)
    {
        $ba = BudgetAllocAtion::whereCode(vaultout($cipher))->firstOrFail();
        if ($ba && $ba->creator_id == auser()->id) {
            $ba->status = 'approved';
            $ba->approved_date = date('Y-m-d H:i:s');
            $ba->save();
            tracelog($ba, 'locked and closed for modification');
            Notification::send($ba->creator, new StatusChangedNotification($ba));
        }

        return redirect()->route('portal.budget-allocations.show', $cipher)
            ->withSuccess('Budget Allocation Entry has been locked and closed for modification.');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', BudgetAllocation::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.budget-allocations.index'), 'name'=>'Budget Allocation'],
            ['name'=>'Budget Allocation Archives for ' . $organization->name],
        ];
        $search = $request->get('search', '');

        $allocations = BudgetAllocation::organizationWide()
            ->onlyTrashed()
            ->sortable()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.budget-allocations.table', compact('allocations'));
        }

        return view('portal.outflows.budget-allocations.archives', compact('breadcrumbs', 'allocations'));
    }

    public function forceDelete($id)
    {
        $allocation = BudgetAllocation::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $allocation, BudgetAllocation::class);
        $allocation->forceDelete();

        return redirect()->route('portal.budget-allocations.archives')
                ->with('success', 'Budget Allocation entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('force-delete-any', BudgetAllocation::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocation::withTrashed()->find($bulkids);
        foreach ($allocations as $so) {
            $so->forceDelete();
        }

        return redirect()->route('portal.budget-allocations.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $ba = BudgetAllocation::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $ba, BudgetAllocation::class);
        $ba->restore();
        tracelog($ba, 'restored');

        session()->flash('success', 'Budget Allocation entry has been restored successfully!');

        return redirect()->route('portal.budget-allocations.archives');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', BudgetAllocation::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocation::withTrashed()->find($bulkids);
        foreach ($allocations as $ba) {
            $ba->restore();
            tracelog($ba, 'restored');
        }

        return redirect()->route('portal.budget-allocations.archives')
            ->with('success', 'Selected entries have been restored!');
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $ba = BudgetAllocation::with('allocationItems')
            ->whereCode(vaultout($cipher))
            ->lockForUpdate()->first();
        $this->authorize('update', $ba, BudgetAllocation::class);

        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.budget-allocations.index'), 'name'=>'Budget Allocation'],
            ['name'=> 'Edit Budget Allocation Entry for ' . $organization->name . ' #' . $ba->code],
        ];

        $payees = Vendor::organizationWide()->get();
        $projects = Project::all();

        return view(
            'portal.outflows.budget-allocations.edit',
            compact('breadcrumbs', 'organization', 'projects', 'ba', 'payees')
        );
    }

    public function update(AllocationUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->item_group);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Budget allocations items contain invalid format.');
        }

        $organization = auser()->organization;
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            if (is_numeric($request->project)) {
                $project = Project::find($request->project);
                if (!$project) {
                    return redirect()->route('portal.budget-allocations.index')
                        ->withDanger('Invalid Project ID received');
                }
            } else {
                $project = Project::create([
                    'name' => $request->project,
                ]);
            }
            $decipher = vaultout($cipher);
            $ba = BudgetAllocation::organizationWide()
                ->whereCode($decipher)->first();
            $this->authorize('update', $ba, BudgetAllocation::class);
            $ba->organization_id = $organization->id;
            $ba->requestor = $request->requestor;
            $ba->purpose = $request->purpose;
            $ba->request_date = $request->request_date;

            $ba->payee_id = getPayee($request->payee);
            $ba->frequency = $request->frequency;

            if ($request->frequency == 'onetime') {
                $ba->approx_date = $request->approx_date;
            } else {
                $ranges = explode(' - ', $request->range_date);
                $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
                $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);

                $ba->start_date = $startdate;
                $ba->end_date = $enddate;
            }

            $ba->total_amt = $request->total_amt_breakdown_inp;
            $ba->project_id = $project->id;
            $ba->creator_id = auser()->id;
            $ba->notes = $request->notes;
            // $ba->status = $request->status;
            $ba->status = 'active';
            $ba->save();

            $items = json_decode($request->item_group);
            $count = count($items);
            if ($count > 0) {
                foreach ($items as $item) {
                    $soi = AllocationItem::updateOrCreate(
                        ['id' => $item->id],
                        [
                            'budget_allocation_id' => $ba->id,
                            'allocation_item' => $item->budget_item,
                            'approx_amt' => $item->budget_amt,
                            'organization_id' => $organization->id,
                        ]
                    );
                }
            }
            DB::commit();

            if ($ba->status == 'draft') {
                tracelog($ba, 'drafted');
            } else {
                tracelog($ba, 'submitted');
            }

            $status_msg = [
                'draft' => 'Budget Allocation form saved as draft!',
                'submitted' => 'Budget Allocation form saved for printing!',
            ];

            return redirect()->route('portal.budget-allocations.index')->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.budget-allocations.index')->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function removeItem($id)
    {
        $item = AllocationItem::find($id);
        $item->delete();

        return response()->json('success');
    }
}
