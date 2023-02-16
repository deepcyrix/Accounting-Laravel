<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\AllocationStoreRequest;
use App\Models\Activity;
use App\Models\MediaFile;
use App\Models\Outflows\AllocationItem;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Project;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Storage;
use Str;

class BudgetAllocationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', BudgetAllocation::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['name' => 'Budget Allocations for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $allocations = BudgetAllocation::organizationWide()
            ->sortable()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();
        
        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $allocations = BudgetAllocation::organizationWide()
                ->sortable()
                ->search($search)
                ->whereBetween('request_date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }
    

        $request->session()->put('allocations', $allocations);
        if ($request->ajax()) {
            return view('portal.outflows.budget-allocations.table', compact('allocations'));
        }

        return view('portal.outflows.budget-allocations.index', compact('breadcrumbs', 'allocations', 'search'));
    }

    public function create()
    {
        $this->authorize('create', BudgetAllocation::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.budget-allocations.index'), 'name'=>'Budget Allocations'],
            ['name'=> 'Create Budget Allocation Entry for ' . $org->name],
        ];

        $projects = Project::all();

        return view('portal.outflows.budget-allocations.create', compact('breadcrumbs', 'org', 'projects'));
    }

    public function store(AllocationStoreRequest $request)
    {
        $this->authorize('create', BudgetAllocation::class);
        $org = auser()->organization;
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

            $ba = new BudgetAllocation();
            $ba->organization_id = $org->id;
            $ba->requestor = $request->requestor;
            $ba->purpose = $request->purpose;
            $ba->request_date = $request->request_date;
            $ba->payee = $request->payee;
            $ba->total_amt = $request->total_amt_breakdown_inp;
            $ba->project_id = $project->id;
            $ba->creator_id = auser()->id;
            $ba->notes = $request->notes;
            $ba->status = $request->status;
            $ba->save();

            $items = json_decode($request->so_lines);
            $count = count($items);
            if ($count > 0) {
                foreach ($items as $item) {
                    $soi = new AllocationItem();
                    $soi->budget_allocation_id = $ba->id;
                    $soi->budget_item = $item->budget_item;
                    $soi->budget_amt = $item->budget_amt;
                    $soi->organization_id = $org->id;
                    $soi->save();
                }
            }
            DB::commit();

            if ($ba->status == 'draft') {
                activity()
                    ->performedOn($ba)
                    ->useLog('ba')
                    ->causedBy(auser()->id)
                    ->log('drafted');
            } else {
                activity()
                    ->performedOn($ba)
                    ->useLog('ba')
                    ->causedBy(auser()->id)
                    ->log('submitted');
            }

            $status_msg = [
                'draft' => 'Budget Allocation form saved as draft!',
                'submitted' => 'Budget Allocation form saved for printing!',
            ];

            return redirect()->route('portal.budget-allocations.index')->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.budget-allocations.index')->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $allocation = BudgetAllocation::organizationWide()
            ->where('id', $id)->first();
        $allocation->delete();

        activity()
            ->performedOn($allocation)
            ->useLog('ba')
            ->causedBy(auser()->id)
            ->log('deleted');

        return redirect()->route('portal.budget-allocations.index')
                ->with('success', 'Budget Allocation entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocation::find($bulkids);
        foreach ($allocations as $so) {
            $so->delete();

            activity()
                ->performedOn($so)
                ->useLog('ba')
                ->causedBy(auser()->id)
                ->log('deleted');
        }

        return redirect()->route('portal.budget-allocations.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function show(Request $request, $cipher)
    {
        $org = auser()->organization;
        $allocation = BudgetAllocation::organizationWide()->whereCode(vaultout($cipher))->first();
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.budget-allocations.index'), 'name'=>'Budget Allocation Forms'],
            ['name'=>   'Budget Allocation Form details'],
        ];

        $activities = Activity::where('subject_type', BudgetAllocation::class)->where('subject_id', $allocation->id)->get();

        return view('portal.outflows.budget-allocations.show', compact(
            'breadcrumbs',
            'org',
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

            activity()
                ->performedOn($ba)
                ->useLog('ba')
                ->causedBy(auser()->id)
                ->log('submitted');
        }

        return redirect()->route('portal.budget-allocations.show', $cipher)->withSuccess('Budget Allocation Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
        ]);

        DB::beginTransaction();
        try {
            $ba = BudgetAllocation::whereCode(vaultout($cipher))->firstOrFail();
            if ($ba && $ba->creator_id == auser()->id) {
                $ba->status = 'uploaded';
                $ba->uploaded_date = date('Y-m-d H:i:s');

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
                    ]);
                    $ba->attachments()->save($media);
                }
                $ba->save();
                DB::commit();

                activity()
                    ->performedOn($ba)
                    ->useLog('ba')
                    ->causedBy(auser()->id)
                    ->log('uploaded');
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

            activity()
                ->performedOn($ba)
                ->useLog('ba')
                ->causedBy(auser()->id)
                ->log('locked and closed for modification');
        }

        return redirect()->route('portal.budget-allocations.show', $cipher)
            ->withSuccess('Budget Allocation Entry has been locked and closed for modification.');
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.budget-allocations.index'), 'name'=>'Budget Allocation'],
            ['name'=>'Budget Allocation Archives for ' . $org->name],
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
        $allocation->forceDelete();

        return redirect()->route('portal.budget-allocations.archives')
                ->with('success', 'Budget Allocation entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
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
        $so = BudgetAllocation::organizationWide()->withTrashed()->find($id);
        $so->restore();

        activity()
            ->performedOn($so)
            ->useLog('ba')
            ->causedBy(auser()->id)
            ->log('restored');

        session()->flash('success', 'Budget Allocation entry has been restored successfully!');

        return redirect()->route('portal.budget-allocations.archives');
    }

    public function batchRestore(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocation::withTrashed()->find($bulkids);
        foreach ($allocations as $so) {
            $so->restore();

            activity()
                ->performedOn($so)
                ->useLog('ba')
                ->causedBy(auser()->id)
                ->log('restored');
        }

        return redirect()->route('portal.budget-allocations.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
