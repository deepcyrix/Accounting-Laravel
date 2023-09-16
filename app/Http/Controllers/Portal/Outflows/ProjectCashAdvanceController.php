<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\PcaQuickStoreRequest;
use App\Http\Requests\Portal\ProjectAdvanceStoreRequest;
use App\Http\Requests\Portal\ProjectAdvanceUpdateRequest;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Project;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Storage;

class ProjectCashAdvanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', ProjectCashAdvance::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['name' => 'Project Cash Advances for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->sortable()
            ->search($search)
            ->latest();

        $projectCashAdvances = setSessionDateRangePaginate($request, 'projectCashAdvances', $projectCashAdvances, 'request_date');

        if ($request->ajax()) {
            return view('portal.outflows.project-cash-advances.table', compact('projectCashAdvances'));
        }

        return view('portal.outflows.project-cash-advances.index', compact('breadcrumbs', 'projectCashAdvances', 'search'));
    }

    public function create()
    {
        $this->authorize('create', ProjectCashAdvance::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
            ['name'=> 'Create Project Cash Advance Entry for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'project-cash-advances')->get()->sortBy('level');
        $projects = Project::all();

        return view(userSide() . '.outflows.project-cash-advances.create', compact('breadcrumbs', 'organization', 'projects', 'signatories'));
    }

    public function quickCreate()
    {
        $this->authorize('create', ProjectCashAdvance::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
            ['name'=> 'Create project Cash Advance Entry for ' . $organization->name],
        ];
        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'project-cash-advances')->get()->sortBy('level');
        $projects = Project::all();

        return view(userSide() . '.outflows.project-cash-advances.quick-create', compact('breadcrumbs', 'organization', 'projects', 'signatories'));
    }

    public function quickStore(PcaQuickStoreRequest $request)
    {
        $this->authorize('create', ProjectCashAdvance::class);
        DB::beginTransaction();
        try {
            if (is_numeric($request->project)) {
                $project = Project::find($request->project);
                if (!$project) {
                    return redirect()->route('portal.payment-requests.index')
                        ->withDanger('Invalid Project ID received');
                }
            } else {
                $project = Project::create([
                    'name' => $request->project,
                ]);
            }

            $organization = auser()->organization;
            $advanceEntry = new ProjectCashAdvance();
            $advanceEntry->organization_id = $organization->id;
            $advanceEntry->creator_id = auser()->id;
            $advanceEntry->project_id = $project->id;
            $advanceEntry->request_date = $request->request_date;
            $advanceEntry->requestor = $request->requestor;
            $advanceEntry->status = $request->status;
            $advanceEntry->budget_amt = $request->budget_amt;
            $advanceEntry->purpose = $request->purpose;
            $advanceEntry->save();
            createSignatories($advanceEntry, $request);

            if ($advanceEntry->status == 'draft') {
                $advanceEntry->drafted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'drafted without breakdown');
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'saved for printing without breakdown');
            }
            DB::commit();
            $status_msg = [
                'draft' => 'Project Cash Advance entry saved as draft!',
                'submitted' => 'Project Cash Advance entry saved for printing!',
            ];

            return redirect()->route('portal.project-cash-advances.show', vaultin($advanceEntry->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.project-cash-advances.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function store(ProjectAdvanceStoreRequest $request)
    {
        $this->authorize('create', ProjectCashAdvance::class);
        DB::beginTransaction();
        try {
            if (is_numeric($request->project)) {
                $project = Project::find($request->project);
                if (!$project) {
                    return redirect()->route('portal.project-cash-advances.index')
                        ->withDanger('Invalid Project ID received');
                }
            } else {
                $project = Project::create([
                    'name' => $request->project,
                ]);
            }

            $organization = auser()->organization;
            $advanceEntry = new ProjectCashAdvance();
            $advanceEntry->organization_id = $organization->id;
            $advanceEntry->creator_id = auser()->id;
            $advanceEntry->request_date = $request->request_date;
            $advanceEntry->requestor = $request->requestor;
            $advanceEntry->status = $request->status;
            $advanceEntry->budget_amt = $request->budget_amt;
            $advanceEntry->purpose = $request->purpose;
            $advanceEntry->project_id = $project->id;
            $advanceEntry->save();
            createSignatories($advanceEntry, $request);

            $count = count($request->lq_item_group);
            for ($i = 0; $i < $count; $i++) {
                $lq = new ProjectLiquidation();
                $lq->organization_id = $organization->id;
                $lq->project_cash_advance_id = $advanceEntry->id;
                $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                $lq->save();
            }

            if ($advanceEntry->status == 'draft') {
                $advanceEntry->drafted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'drafted');
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'saved for printing');
            }
            DB::commit();

            $status_msg = [
                'draft' => 'Project Cash Advance entry saved as draft!',
                'submitted' => 'Project Cash Advance entry saved for printing!',
            ];

            return redirect()->route('portal.project-cash-advances.show', vaultin($advanceEntry->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.project-cash-advances.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $advanceEntry = ProjectCashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
        $this->authorize('view', $advanceEntry, ProjectCashAdvance::class);

        if ($advanceEntry && $advanceEntry->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
                ['name'=>   'Project Cash Advance Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();

            $steps = [
                ['status' => 'draft', 'date' => humanify($advanceEntry->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($advanceEntry->submitted_date), 'display' => 'For Printing'],
                ['status' => 'uploaded', 'date' => humanify($advanceEntry->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                ['status' => 'liquidated', 'date' => humanify($advanceEntry->liquidated_date), 'display' => 'With Liquidations'],
                ['status' => 'approved', 'date' => humanify($advanceEntry->approved_date), 'display' => 'Closed'],
            ];

            if ($advanceEntry->signatories->count() > 0) {
                $signatories = $advanceEntry->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->where('document_type', 'project-cash-advances')->get()->sortBy('level');
            }
            $activities = Activity::where('subject_type', ProjectCashAdvance::class)
                ->where('subject_id', $advanceEntry->id)
                ->get();

            return view(userSide() . '.outflows.project-cash-advances.show', compact(
                'breadcrumbs',
                'organization',
                'signatories',
                'pca',
                'cipher',
                'paymentRequests',
                'steps',
                'activities'
            ));
        } else {
            return redirect()->route('portal.project-cash-advances.index')
                ->with('danger', 'Invalid project cash advance entry..');
        }
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
            ['name'=> 'Edit Project Cash Advance Entry for ' . $organization->name],
        ];

        $projects = Project::all();

        $advanceEntry = ProjectCashAdvance::organizationWide()
            ->whereCode(vaultout($cipher))
            ->lockForUpdate()->first();
        $this->authorize('update', $advanceEntry, ProjectCashAdvance::class);
        if ($advanceEntry && $advanceEntry->status == 'draft' && $advanceEntry->organization_id == auser()->active_organization_id) {
            return view('portal.outflows.project-cash-advances.edit', compact('breadcrumbs', 'organization', 'projectCashAdvance', 'cipher', 'projects'));
        } else {
            return redirect()->back()
                ->withDanger('Invalid action..');
        }
    }

    public function update(ProjectAdvanceUpdateRequest $request, $cipher)
    {
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $advanceEntry = ProjectCashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
            $this->authorize('update', $advanceEntry, ProjectCashAdvance::class);
            $advanceEntry->request_date = $request->request_date;
            $advanceEntry->requestor = $request->requestor;
            $advanceEntry->status = $request->status;
            $advanceEntry->budget_amt = $request->budget_amt;
            $advanceEntry->purpose = $request->purpose;
            $advanceEntry->approved_by = $request->approved_by;
            $advanceEntry->released_by = $request->released_by;
            $advanceEntry->validated_by = $request->validated_by;
            $advanceEntry->liquidated_by = $request->liquidated_by;
            $advanceEntry->save();

            ProjectLiquidation::where('project_cash_advance_id', $advanceEntry->id)->delete();
            if ($request->lq_item_group) {
                $count = count($request->lq_item_group);
                for ($i = 0; $i < $count; $i++) {
                    $lq = new ProjectLiquidation();
                    $lq->organization_id = $organization->id;
                    $lq->cash_advance_id = $advanceEntry->id;
                    $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                    $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                    $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                    $lq->save();
                }
            }

            if ($advanceEntry->status == 'draft') {
                $advanceEntry->drafted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'drafted');
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'submitted');
            }
            DB::commit();

            $status_msg = [
                'draft' => 'Project Cash Advance entry saved as draft!',
                'submitted' => 'Project Cash Advance entry submitted for approval!',
            ];

            return redirect()->route('portal.project-cash-advances.show', $cipher)
                ->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.project-cash-advances.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function submit($cipher)
    {
        $advanceEntry = ProjectCashAdvance::whereCode(vaultout($cipher))->firstOrFail();
        if ($advanceEntry && $advanceEntry->creator_id == auser()->id) {
            $advanceEntry->status = 'submitted';
            $advanceEntry->submitted_date = date('Y-m-d H:i:s');
            $advanceEntry->save();
            tracelog($advanceEntry, 'submitted');
            Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
        }

        return redirect()->route('portal.project-cash-advances.show', $cipher)->withSuccess('Project Cash Advance Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        DB::beginTransaction();
        try {
            $advanceEntry = ProjectCashAdvance::whereCode(vaultout($cipher))->firstOrFail();
            if ($advanceEntry && $advanceEntry->creator_id == auser()->id) {
                $advanceEntry->status = 'uploaded';
                $advanceEntry->uploaded_date = date('Y-m-d H:i:s');

                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $caff = $advanceEntry->attachments()->whereType('ff')->first();
                    if ($caff && Storage::disk('attachments')->exists($caff->attachment)) {
                        Storage::disk('attachments')->delete($caff->attachment);
                    }
                    $file = request()->file('entity_upload_file');
                    $filename = $advanceEntry->organization->code . '/project-cash-advances/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);
                    $advanceEntry->attachments()->save($media);
                }
                $advanceEntry->save();
                DB::commit();
                tracelog($advanceEntry, 'uploaded');
                Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
            }

            return redirect()->route('portal.project-cash-advances.show', $cipher)->withSuccess('Project Cash Advance form file has been uploaded.');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.project-cash-advances.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function liquidize($cipher)
    {
        $organization = auser()->organization;
        $advanceEntry = ProjectCashAdvance::whereCode(vaultout($cipher))->firstOrFail();

        if ($advanceEntry && $advanceEntry->organization_id == auser()->active_organization_id) {
            if ($advanceEntry->status != 'uploaded') {
                return redirect()->route('portal.project-cash-advances.index')
                    ->with('danger', 'Invalid project cash advance access..');
            }
            $breadcrumbs = [
                ['link' => '/', 'name'=>'Home'],
                ['name' => 'Documents'],
                ['link' => route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
                ['link' => route('portal.project-cash-advances.show', $cipher), 'name' => 'Project Cash Advance Details'],
                ['name' => 'Attach Liquidation Form for ' . $advanceEntry->code],
            ];

            $activities = Activity::where('subject_type', ProjectCashAdvance::class)->where('subject_id', $advanceEntry->id)->get();

            return view('portal.outflows.project-cash-advances.liquidize', compact(
                'breadcrumbs',
                'activities',
                'organization',
                'projectCashAdvance'
            ));
        } else {
            return redirect()->route('portal.project-cash-advances.index')
                ->with('danger', 'Invalid cash advance entry..');
        }
    }

    public function approve($cipher)
    {
        $advanceEntry = ProjectCashAdvance::whereCode(vaultout($cipher))->firstOrFail();
        if ($advanceEntry && $advanceEntry->creator_id == auser()->id) {
            $advanceEntry->status = 'approved';
            $advanceEntry->approved_date = date('Y-m-d H:i:s');
            $advanceEntry->save();
            tracelog($advanceEntry, 'locked and closed for modification');
            Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
        }

        return redirect()->route('portal.project-cash-advances.show', $cipher)
            ->withSuccess('Project Cash Advance Entry has been locked and closed for modification.');
    }

    public function destroy($id)
    {
        $cashAdvance = ProjectCashAdvance::findOrFail($id);
        $this->authorize('delete', $cashAdvance, ProjectCashAdvance::class);
        foreach ($cashAdvance->liquidations() as $lq) {
            $lq->delete();
        }
        $cashAdvance->delete();

        return redirect()->route('portal.project-cash-advances.index')
                ->withSuccess('Project Cash Advance entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', ProjectCashAdvance::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $projectCashAdvances = ProjectCashAdvance::find($bulkids);
        foreach ($projectCashAdvances as $advanceEntry) {
            if ($advanceEntry->liquidations) {
                $advanceEntry->liquidations()->delete();
            }
            $advanceEntry->delete();
            tracelog($advanceEntry, 'deleted');
        }

        return redirect()->route('portal.cash-advances.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', ProjectCashAdvance::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Cash Advances'],
            ['name'=>'Project Cash Advance Archives for ' . $organization->name],
        ];
        $search = $request->get('search', '');

        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.project-cash-advances.table', compact('projectCashAdvances'));
        }

        return view('portal.outflows.project-cash-advances.archives', compact('breadcrumbs', 'projectCashAdvances'));
    }

    public function forceDelete($id)
    {
        $advanceEntry = ProjectCashAdvance::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $advanceEntry, ProjectCashAdvance::class);
        foreach ($advanceEntry->liquidations() as $lq) {
            $lq->withTrashed()->forceDelete();
        }
        $advanceEntry->forceDelete();

        return redirect()->route('portal.project-cash-advances.archives')
                ->with('success', 'Project Cash Advance entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('force-delete-any', ProjectCashAdvance::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $projectCashAdvances = ProjectCashAdvance::withTrashed()->find($bulkids);
        foreach ($projectCashAdvances as $lq) {
            $lq->liquidations()->forceDelete();
            $lq->forceDelete();
        }

        return redirect()->route('portal.project-cash-advances.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $cv = ProjectCashAdvance::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $cv, ProjectCashAdvance::class);
        if ($cv->hasExistingRelatedToPaymentRequest()) {
            return redirect()->route('portal.project-cash-advances.archives')
                ->with('warning', 'Project Cash Advance entry cannot be restored!');
        }
        $cv->restore();

        return redirect()->route('portal.project-cash-advances.archives')
            ->withSuccess('Project Cash Advance entry has been restored successfully!');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', ProjectCashAdvance::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $projectCashAdvances = ProjectCashAdvance::withTrashed()->find($bulkids);
        foreach ($projectCashAdvances as $lq) {
            if ($lq->hasExistingRelatedToPaymentRequest()) {
                return redirect()->route('portal.project-cash-advances.archives')
                    ->with('warning', 'Project Cash Advance entry ' . $lq->code . ' cannot be restored!');
            }
            $lq->liquidations()->restore();
            $lq->restore();
        }

        return redirect()->route('portal.project-cash-advances.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
