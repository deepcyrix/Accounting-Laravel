<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\ProjectAdvanceStoreRequest;
use App\Models\Outflows\PaymentRequest;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectLiquidation;
use DB;
use Illuminate\Http\Request;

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

    public function store(ProjectAdvanceStoreRequest $request)
    {
        $this->authorize('create', ProjectCashAdvance::class);
        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $ca = new ProjectCashAdvance();
            $ca->organization_id = $org->id;
            $ca->creator_id = auser()->id;
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->project = $request->project;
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
                    ->log('submitted');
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
                ['status' => 'uploaded', 'date' => humanify($pca->uploaded_date), 'display' => 'Uploaded PDF'],
                ['status' => 'liquidated', 'date' => humanify($pca->liquidated_date), 'display' => 'With Liquidations'],
                ['status' => 'approved', 'date' => humanify($pca->approved_date), 'display' => 'Approved/Closed'],
            ];

            $activities = Activity::where('subject_type', ProjectCashAdvance::class)
                ->where('subject_id', $pca->id)
                ->get();

            return view('portal.outflows.project-cash-advances.show', compact(
                'breadcrumbs',
                'org',
                'pca', 
                'paymentRequests',
                'steps',
                'activities'
            ));
        } else {
            return redirect()->route('portal.project-cash-advances.index')
                ->with('danger', 'Invalid project cash advance entry..');
        }
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Project Cash Advances'],
            ['name'=>'Project Cash Advances Archives for ' . $org->name],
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
