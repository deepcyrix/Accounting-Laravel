<?php

namespace App\Http\Controllers\Deep\Outflows;

use App\Models\Activity;
use App\Models\Perspective;
use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\CashAdvanceStoreRequest;
use App\Http\Requests\Deep\CashAdvanceUpdateRequest;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentRequest;
use DB;
use Illuminate\Http\Request;
use Str;

class CashAdvanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', CashAdvance::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Cash Advances for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $cashAdvances = CashAdvance::organizationWide()
            ->sortable()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.outflows.cash-advances.table', compact('cashAdvances'));
        }

        return view('deep.outflows.cash-advances.index', compact('breadcrumbs', 'cashAdvances', 'search'));
    }

    public function create()
    {
        // $this->authorize('create', CashAdvance::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.cash-advances.index'), 'name'=>'Cash Advances'],
            ['name'=> 'Create Cash Advance Entry for ' . $org->name],
        ];

        return view('deep.outflows.cash-advances.create', compact('breadcrumbs', 'org'));
    }

    public function store(CashAdvanceStoreRequest $request)
    {
        // $this->authorize('create', CashAdvance::class);
        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $ca = new CashAdvance();
            $ca->organization_id = $org->id;
            $ca->creator_id = auser()->id;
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

            $count = count($request->lq_item_group);
            for ($i = 0; $i < $count; $i++) {
                $lq = new Liquidation();
                $lq->organization_id = $org->id;
                $lq->cash_advance_id = $ca->id;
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
                activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->log('submitted');
            }
            DB::commit();
            $status_msg = [
                'draft' => 'Cash Advance entry saved as draft!',
                'submitted' => 'Cash Advance entry saved and is set for approval!',
            ];

            return redirect()->route('deep.cash-advances.show', vaultin($ca->code))->with('success', $status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.cash-advances.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $ca = CashAdvance::organizationWide()->where('code', vaultout($cipher))->first();
        if ($ca && $ca->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('deep.cash-advances.index'), 'name'=>'Cash Advances'],
                ['name'=>   'Cash Advance Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();

            $activities = Activity::where('subject_type', CashAdvance::class)->where('subject_id', $ca->id)->get();

            return view('deep.outflows.cash-advances.show', compact(
                'activities',
                'breadcrumbs',
                'organization',
                'ca',
                'paymentRequests'
            ));
        } else {
            return redirect()->route('deep.cash-advances.index')
                ->with('danger', 'Invalid cash advance entry..');
        }
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.cash-advances.index'), 'name'=>'Cash Advances'],
            ['name'=> 'Edit Cash Advance Entry for ' . $organization->name],
        ];

        $cashAdvance = CashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
        if ($cashAdvance && $cashAdvance->status == 'draft' && $cashAdvance->organization_id == auser()->active_organization_id) {
            return view('deep.outflows.cash-advances.edit', compact('breadcrumbs', 'organization', 'cashAdvance', 'cipher'));
        } else {
            return redirect()->back()
                ->with('danger', 'Invalid action..');
        }
    }

    public function update(CashAdvanceUpdateRequest $request, $cipher)
    {
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $ca = CashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->save();

            Liquidation::where('cash_advance_id', $ca->id)->delete();
            $count = count($request->lq_item_group);
            for ($i = 0; $i < $count; $i++) {
                $lq = new Liquidation();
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
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
            }
            DB::commit();

            $status_msg = [
                'draft' => 'Cash Advance entry saved as draft!',
                'submitted' => 'Cash Advance entry submitted for approval!',
            ];

            return redirect()->route('deep.cash-advances.show', $cipher)
                ->with('success', $status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.cash-advances.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function submit($cipher)
    {
        $ca = CashAdvance::whereCode(vaultout($cipher))->firstOrFail();
        if ($ca && $ca->creator_id == auser()->id) {
            $ca->status = 'submitted';
            $ca->submitted_date = date('Y-m-d H:i:s');
            $ca->save();

            activity()
                ->performedOn($ca)
                ->useLog('ca')
                ->causedBy(auser()->id)
                ->log('for printing');

            // notify approver here
            // $recipient = User::find($request->approver);
            // $details = [
            //     'full_name' => $recipient->full_name,
            //     'code' => $ca->code,
            // ];
            // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
            // Notification::send(auser(), new CashAdvanceSubmittedNotification($ca));
            // Notification::send($recipient, new CashAdvanceForApprovalNotification($ca));
        }

        return redirect()->route('deep.cash-advances.show', vaultin($ca->code))->withSuccess('Cash Advance Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'ca_upload_file' => 'required|file|mimes:pdf'
        ]);

        $ca = CashAdvance::whereCode(vaultout($cipher))->firstOrFail();
        if ($ca && $ca->creator_id == auser()->id) {
            $ca->status = 'uploaded';
            $ca->uploaded_date = date('Y-m-d H:i:s');

            $uuid = Str::uuid();
            $ca->uuid = $uuid;
            if (request()->hasFile('ca_upload_file')) {
                $file = request()->file('ca_upload_file');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('cash-advances/'.$ca->organization->code, $path, 's3');
                $ca->attachment = $path;
            }
            $ca->save();

            activity()
                ->performedOn($ca)
                ->useLog('ca')
                ->causedBy(auser()->id)
                ->log('uploaded');

            // notify approver here
            // $recipient = User::find($request->approver);
            // $details = [
            //     'full_name' => $recipient->full_name,
            //     'code' => $ca->code,
            // ];
            // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
            // Notification::send(auser(), new CashAdvanceSubmittedNotification($ca));
            // Notification::send($recipient, new CashAdvanceForApprovalNotification($ca));
        }

        return redirect()->route('deep.cash-advances.show', $cipher)->withSuccess('Cash Advance offline file has been uploaded.');
    }

    public function liquidize($cipher)
    {
        $org = auser()->organization;
        $cashAdvance = CashAdvance::whereCode(vaultout($cipher))->firstOrFail();

        if ($cashAdvance && $cashAdvance->organization_id == auser()->active_organization_id) {
            if ($cashAdvance->status != 'uploaded') {
                return redirect()->route('deep.cash-advances.index')
                    ->with('danger', 'Invalid cash advance access..');
            }
            $breadcrumbs = [
                ['link' => '/', 'name'=>'Home'],
                ['name' => 'Documents'],
                ['link' => route('deep.cash-advances.index'), 'name'=>'Cash Advances'],
                ['link' => route('deep.cash-advances.show', $cipher), 'name' => 'Cash Advance Details'],
                ['name' => 'Attach Liquidation Form for ' . $cashAdvance->code],
            ];

            return view('deep.outflows.cash-advances.liquidize', compact(
                'appStatuses',
                'breadcrumbs',
                'org',
                'cashAdvance'
            ));
        } else {
            return redirect()->route('deep.cash-advances.index')
                ->with('danger', 'Invalid cash advance entry..');
        }
    }

    public function liquidate(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $ca = CashAdvance::where('code', $request->code)->firstOrFail();
        if ($ca){
            $ca->status = 'liquidated';
            $ca->save();

            return redirect()->route('deep.cash-advances.show', $ca->code)
                ->with('success', 'Cash Advance Entry has been liquidated. Form modification closed..');
        } else {
            return redirect()->route('deep.cash-advances.show', $ca->code)
                ->with('danger', 'Cannot approve request..');
        }
    }

    public function destroy($id)
    {
        $cashAdvance = CashAdvance::organizationWide()
            ->where('id', $id)->first();

        foreach($cashAdvance->liquidations() as $lq){
            $lq->delete();
        }
        $cashAdvance->delete();

        return redirect()->route('deep.cash-advances.index')
                ->with('success', 'Cash Advance entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $cashAdvances = CashAdvance::find($bulkids);
        foreach ($cashAdvances as $ca) {
            $ca->liquidations()->delete();
            $ca->delete();
        }

        return redirect()->route('deep.cash-advances.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
