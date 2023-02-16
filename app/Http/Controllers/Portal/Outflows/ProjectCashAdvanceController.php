<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\PcaQuickStoreRequest;
use App\Http\Requests\Portal\ProjectAdvanceStoreRequest;
use App\Http\Requests\Portal\ProjectAdvanceUpdateRequest;
use App\Models\Activity;
use App\Models\MediaFile;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Project;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Storage;
use Str;

class ProjectCashAdvanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', ProjectCashAdvance::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['name' => 'Project Cash Advances for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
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
            $projectCashAdvances = ProjectCashAdvance::organizationWide()
                ->search($search)
                ->sortable()
                ->whereBetween('request_date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $request->session()->put('projectCashAdvances', $projectCashAdvances);
        if ($request->ajax()) {
            return view('portal.outflows.project-cash-advances.table', compact('projectCashAdvances'));
        }

        return view('portal.outflows.project-cash-advances.index', compact('breadcrumbs', 'projectCashAdvances', 'search'));
    }

    public function create()
    {
        $this->authorize('create', ProjectCashAdvance::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
            ['name'=> 'Create Project Cash Advance Entry for ' . $org->name],
        ];

        $projects = Project::all();

        return view('portal.outflows.project-cash-advances.create', compact('breadcrumbs', 'org', 'projects'));
    }

    public function quickCreate()
    {
        $this->authorize('create', ProjectCashAdvance::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
            ['name'=> 'Create project Cash Advance Entry for ' . $org->name],
        ];
        $projects = Project::all();

        return view('portal.outflows.project-cash-advances.quick-create', compact('breadcrumbs', 'org', 'projects'));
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

            $org = auser()->organization;
            $ca = new ProjectCashAdvance();
            $ca->organization_id = $org->id;
            $ca->creator_id = auser()->id;
            $ca->project_id = $project->id;
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->save();

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                activity()
                    ->performedOn($ca)
                    ->useLog('pca')
                    ->causedBy(auser()->id)
                    ->log('drafted without breakdown');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->log('saved for printing without breakdown');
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
                    return redirect()->route('portal.payment-requests.index')
                        ->withDanger('Invalid Project ID received');
                }
            } else {
                $project = Project::create([
                    'name' => $request->project,
                ]);
            }

            $org = auser()->organization;
            $ca = new ProjectCashAdvance();
            $ca->organization_id = $org->id;
            $ca->creator_id = auser()->id;
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->project_id = $project->id;
            $ca->approved_by = $request->approved_by;
            $ca->released_by = $request->released_by;
            $ca->validated_by = $request->validated_by;
            $ca->liquidated_by = $request->liquidated_by;
            $ca->save();

            $count = count($request->lq_item_group);
            for ($i = 0; $i < $count; $i++) {
                $lq = new ProjectLiquidation();
                $lq->organization_id = $org->id;
                $lq->project_cash_advance_id = $ca->id;
                $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                $lq->save();
            }

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                activity()
                    ->performedOn($ca)
                    ->useLog('pca')
                    ->causedBy(auser()->id)
                    ->log('drafted');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                activity()
                    ->performedOn($ca)
                    ->useLog('pca')
                    ->causedBy(auser()->id)
                    ->log('saved for printing');
            }
            DB::commit();

            $status_msg = [
                'draft' => 'Project Cash Advance entry saved as draft!',
                'submitted' => 'Project Cash Advance entry saved and is set for printing!',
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
        $org = auser()->organization;
        $pca = ProjectCashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();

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

            $activities = Activity::where('subject_type', ProjectCashAdvance::class)
                ->where('subject_id', $pca->id)
                ->get();

            return view('portal.outflows.project-cash-advances.show', compact(
                'breadcrumbs',
                'org',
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

        $projectCashAdvance = ProjectCashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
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
            $ca = ProjectCashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
            $pr->project_id = $project->id;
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

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();

                activity()
                    ->performedOn($ca)
                    ->useLog('pca')
                    ->causedBy(auser()->id)
                    ->log('drafted');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();

                activity()
                    ->performedOn($ca)
                    ->useLog('pca')
                    ->causedBy(auser()->id)
                    ->log('submitted');
            }
            DB::commit();

            $status_msg = [
                'draft' => 'Project Cash Advance entry saved as draft!',
                'submitted' => 'Project Cash Advance entry submitted for approval!',
            ];

            return redirect()->route('portal.project-cash-advances.show', $cipher)
                ->with('success', $status_msg[$request->status]);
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

            activity()
                ->performedOn($ca)
                ->useLog('pca')
                ->causedBy(auser()->id)
                ->log('submitted');
        }

        return redirect()->route('portal.project-cash-advances.show', $cipher)->withSuccess('Project Cash Advance Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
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
                    ]);
                    $ca->attachments()->save($media);
                }
                $ca->save();
                DB::commit();

                activity()
                    ->performedOn($ca)
                    ->useLog('pca')
                    ->causedBy(auser()->id)
                    ->log('uploaded');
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

            activity()
                ->performedOn($ca)
                ->useLog('pca')
                ->causedBy(auser()->id)
                ->log('locked and closed for modification');
        }

        return redirect()->route('portal.project-cash-advances.show', $cipher)
            ->withSuccess('Project Cash Advance Entry has been locked and closed for modification.');
    }

    public function destroy($id)
    {
        $cashAdvance = ProjectCashAdvance::findOrFail($id);
        foreach ($cashAdvance->liquidations() as $lq) {
            $lq->delete();
        }
        $cashAdvance->delete();

        return redirect()->route('portal.project-cash-advances.index')
                ->withSuccess('Project Cash Advance entry deleted!');
    }

    public function batchDelete(Request $request)
    {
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

            activity()
                ->performedOn($ca)
                ->useLog('pca')
                ->causedBy(auser()->id)
                ->log('deleted');
        }

        return redirect()->route('portal.cash-advances.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Cash Advances'],
            ['name'=>'Project Cash Advance Archives for ' . $org->name],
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
        foreach ($projectCashAdvance->liquidations() as $lq) {
            $lq->withTrashed()->forceDelete();
        }
        $projectCashAdvance->forceDelete();

        return redirect()->route('portal.project-cash-advances.archives')
                ->with('success', 'Project Cash Advance entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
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
        ProjectCashAdvance::organizationWide()->withTrashed()->find($id)->restore();

        return redirect()->route('portal.project-cash-advances.archives')
            ->withSuccess('Project Cash Advance entry has been restored successfully!');
    }

    public function batchRestore(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $projectCashAdvances = ProjectCashAdvance::withTrashed()->find($bulkids);
        foreach ($projectCashAdvances as $lq) {
            $lq->liquidations()->restore();
            $lq->restore();
        }

        return redirect()->route('portal.project-cash-advances.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
