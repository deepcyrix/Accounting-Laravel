<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\ProjectAdvanceStoreRequest;
use App\Models\Outflows\PaymentRequest;
use App\Models\Activity;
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
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.project-cash-advances.index'), 'name'=>'Project Project Cash Advances'],
            ['name'=> 'Create Project Cash Advance Entry for ' . $org->name],
        ];

        return view('portal.outflows.project-cash-advances.create', compact('breadcrumbs', 'org'));
    }

    public function store(ProjectAdvanceStoreRequest $request)
    {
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
            } else {
                // $recipient = User::find($request->approver_id);
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                // $ca->projectCashAdvanceTrail()
                //     ->create([
                //         'approved_date' => null,
                //         'approver_id' => $request->approver_id,
                //     ]);
                activity()
                    ->performedOn($ca)
                    ->useLog('pca')
                    ->causedBy(auser()->id)
                    ->log('submitted');
                // $details = [
                //     'full_name' => $recipient->full_name,
                //     'code' => $ca->code,
                // ];
                // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
                // Notification::send($recipient, new CashAdvanceForApprovalNotification($ca));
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
        $pca = ProjectCashAdvance::organizationWide()->where('code', vaultout($cipher))->first();

        if ($pca && $pca->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.cash-advances.index'), 'name'=>'Cash Advances'],
                ['name'=>   'Cash Advance Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();

            $activities = Activity::where('subject_type', ProjectCashAdvance::class)
                ->where('subject_id', $pca->id)
                ->get();

            return view('portal.outflows.project-cash-advances.show', compact(
                'breadcrumbs',
                'org',
                'pca', 
                'paymentRequests',
                'activities'
            ));
        } else {
            return redirect()->route('portal.project-cash-advances.index')
                ->with('danger', 'Invalid project cash advance entry..');
        }
    }
}
