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
            $ca = new ProjectCashAdvance();
            $ca->organization_id = $organization->id;
            $ca->creator_id = auser()->id;
            $ca->project_id = $project->id;
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->save();
            createSignatories($ca, $request);

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'drafted without breakdown');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'saved for printing without breakdown');
            }
            DB::commit();
            $status_msg = [
                'draft' => 'Project Cash Advance entry saved as draft!',
                'submitted' => 'Project Cash Advance entry saved for printing!',
            ];

            return redirect()->route('portal.project-cash-advances.show', vaultin($ca->code))->withSuccess($status_msg[$request->status]);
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
            $ca = new ProjectCashAdvance();
            $ca->organization_id = $organization->id;
            $ca->creator_id = auser()->id;
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->project_id = $project->id;
            $ca->save();
            createSignatories($ca, $request);

            $count = count($request->lq_item_group);
            for ($i = 0; $i < $count; $i++) {
                $lq = new ProjectLiquidation();
                $lq->organization_id = $organization->id;
                $lq->project_cash_advance_id = $ca->id;
                $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                $lq->save();
            }

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'drafted');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'saved for printing');
            }
            DB::commit();

            $status_msg = [
                'draft' => 'Project Cash Advance entry saved as draft!',
                'submitted' => 'Project Cash Advance entry saved for printing!',
            ];

            return redirect()->route('portal.project-cash-advances.show', vaultin($ca->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.project-cash-advances.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $pca = ProjectCashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
        $this->authorize('view', $pca, ProjectCashAdvance::class);

        if ($pca && $pca->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
                ['name'=>   'Project Cash Advance Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();

            $steps = [
                ['status' => 'draft', 'date' => humanify($pca->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($pca->submitted_date), 'display' => 'For Printing'],
                ['status' => 'uploaded', 'date' => humanify($pca->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                ['status' => 'liquidated', 'date' => humanify($pca->liquidated_date), 'display' => 'With Liquidations'],
                ['status' => 'approved', 'date' => humanify($pca->approved_date), 'display' => 'Closed'],
            ];

            if ($pca->signatories->count() > 0) {
                $signatories = $pca->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->where('document_type', 'project-cash-advances')->get()->sortBy('level');
            }
            $activities = Activity::where('subject_type', ProjectCashAdvance::class)
                ->where('subject_id', $pca->id)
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

        $projectCashAdvance = ProjectCashAdvance::organizationWide()
            ->whereCode(vaultout($cipher))
            ->lockForUpdate()->first();
        $this->authorize('update', $projectCashAdvance, ProjectCashAdvance::class);
        if ($projectCashAdvance && $projectCashAdvance->status == 'draft' && $projectCashAdvance->organization_id == auser()->active_organization_id) {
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
            $ca = ProjectCashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
            $this->authorize('update', $ca, ProjectCashAdvance::class);
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->approved_by = $request->approved_by;
            $ca->released_by = $request->released_by;
            $ca->validated_by = $request->validated_by;
            $ca->liquidated_by = $request->liquidated_by;
            $ca->save();

            ProjectLiquidation::where('project_cash_advance_id', $ca->id)->delete();
            if ($request->lq_item_group) {
                $count = count($request->lq_item_group);
                for ($i = 0; $i < $count; $i++) {
                    $lq = new ProjectLiquidation();
                    $lq->organization_id = $organization->id;
                    $lq->cash_advance_id = $ca->id;
                    $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                    $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                    $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                    $lq->save();
                }
            }

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'drafted');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'submitted');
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
        $ca = ProjectCashAdvance::whereCode(vaultout($cipher))->firstOrFail();
        if ($ca && $ca->creator_id == auser()->id) {
            $ca->status = 'submitted';
            $ca->submitted_date = date('Y-m-d H:i:s');
            $ca->save();
            tracelog($ca, 'submitted');
            Notification::send($ca->creator, new StatusChangedNotification($ca));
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
            $ca = ProjectCashAdvance::whereCode(vaultout($cipher))->firstOrFail();
            if ($ca && $ca->creator_id == auser()->id) {
                $ca->status = 'uploaded';
                $ca->uploaded_date = date('Y-m-d H:i:s');

                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $caff = $ca->attachments()->whereType('ff')->first();
                    if ($caff && Storage::disk('attachments')->exists($caff->attachment)) {
                        Storage::disk('attachments')->delete($caff->attachment);
                    }
                    $file = request()->file('entity_upload_file');
                    $filename = $ca->organization->code . '/project-cash-advances/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);
                    $ca->attachments()->save($media);
                }
                $ca->save();
                DB::commit();
                tracelog($ca, 'uploaded');
                Notification::send($ca->creator, new StatusChangedNotification($ca));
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
        $projectCashAdvance = ProjectCashAdvance::whereCode(vaultout($cipher))->firstOrFail();

        if ($projectCashAdvance && $projectCashAdvance->organization_id == auser()->active_organization_id) {
            if ($projectCashAdvance->status != 'uploaded') {
                return redirect()->route('portal.project-cash-advances.index')
                    ->with('danger', 'Invalid project cash advance access..');
            }
            $breadcrumbs = [
                ['link' => '/', 'name'=>'Home'],
                ['name' => 'Documents'],
                ['link' => route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
                ['link' => route('portal.project-cash-advances.show', $cipher), 'name' => 'Project Cash Advance Details'],
                ['name' => 'Attach Liquidation Form for ' . $projectCashAdvance->code],
            ];

            $activities = Activity::where('subject_type', ProjectCashAdvance::class)->where('subject_id', $projectCashAdvance->id)->get();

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
        $ca = ProjectCashAdvance::whereCode(vaultout($cipher))->firstOrFail();
        if ($ca && $ca->creator_id == auser()->id) {
            $ca->status = 'approved';
            $ca->approved_date = date('Y-m-d H:i:s');
            $ca->save();
            tracelog($ca, 'locked and closed for modification');
            Notification::send($ca->creator, new StatusChangedNotification($ca));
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
        foreach ($projectCashAdvances as $ca) {
            if ($ca->liquidations) {
                $ca->liquidations()->delete();
            }
            $ca->delete();
            tracelog($ca, 'deleted');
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
        $projectCashAdvance = ProjectCashAdvance::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $projectCashAdvance, ProjectCashAdvance::class);
        foreach ($projectCashAdvance->liquidations() as $lq) {
            $lq->withTrashed()->forceDelete();
        }
        $projectCashAdvance->forceDelete();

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
