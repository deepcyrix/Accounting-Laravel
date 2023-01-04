<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CashAdvanceStoreRequest;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentRequest;
use DB;
use Illuminate\Http\Request;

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
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.cash-advances.table', compact('cashAdvances'));
        }

        return view('portal.outflows.cash-advances.index', compact('breadcrumbs', 'cashAdvances', 'search'));
    }

    public function create()
    {
        // $this->authorize('create', CashAdvance::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name'=>'Cash Advances'],
            ['name'=> 'Create Cash Advance Entry for ' . $org->name],
        ];

        return view('portal.outflows.cash-advances.create', compact('breadcrumbs', 'org'));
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

            return redirect()->route('portal.cash-advances.show', vaultin($ca->code))->with('success', $status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.cash-advances.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $ca = CashAdvance::organizationWide()->where('code', vaultout($cipher))->first();

        if ($ca && $ca->organization_id == auser()->active_organization_id) {
            $appStatuses = ['approved', 'released', 'validated', 'liquidated'];
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.cash-advances.index'), 'name'=>'Cash Advances'],
                ['name'=>   'Cash Advance Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();

            return view('portal.outflows.cash-advances.show', compact(
                'appStatuses',
                'breadcrumbs',
                'organization',
                'ca',
                'paymentRequests'
            ));
        } else {
            return redirect()->route('portal.cash-advances.index')
                ->with('danger', 'Invalid cash advance entry..');
        }
    }

    public function destroy($id)
    {
        $cashAdvance = CashAdvance::organizationWide()
            ->where('id', $id)->delete();
    }
}
