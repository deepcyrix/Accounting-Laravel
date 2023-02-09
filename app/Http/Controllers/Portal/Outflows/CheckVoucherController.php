<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CheckVoucherStoreRequest;
use App\Models\Activity;
use App\Models\Bank;
use App\Models\Outflows\CheckItem;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use DB;
use Illuminate\Http\Request;

class CheckVoucherController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', CheckVoucher::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Check Vouchers for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $checkVouchers = CheckVoucher::organizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.check-vouchers.table', compact('checkVouchers'));
        }

        return view('portal.outflows.check-vouchers.index', compact('breadcrumbs', 'checkVouchers', 'search'));
    }

    public function create(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.check-vouchers.index'), 'name'=>'Check Vouchers'],
            ['name'=> 'Create Check Voucher Entry for ' . $org->name],
        ];

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(vaultout($request->prid))->first();
            $prid = $pr->id;
        }

        $banks = Bank::all();

        return view('portal.outflows.check-vouchers.create', compact('banks', 'breadcrumbs', 'org', 'prid', 'pr'));
    }

    public function store(CheckVoucherStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $cv = new CheckVoucher();

            $cv->payment_request_id = $request->prid ?? null;

            $cv->organization_id = $org->id;
            $cv->creator_id = auser()->id;
            $cv->date = $request->request_date;
            $cv->status = $request->status;
            $cv->payee = $request->payee;
            $cv->bank_id = $request->bank_id;
            $cv->check_num = $request->check_num;
            $cv->check_date = $request->check_date;
            $cv->total_amt = $request->total_amt;
            // $cv->total_debit = $request->total_debit;
            // $cv->total_credit = $request->total_credit;
            $cv->receiver = $request->receiver;
            $cv->save();

            $count = count($request->cv_item_group);
            for ($i = 0; $i < $count; $i++) {
                $ci = new CheckItem();
                $ci->organization_id = $org->id;
                $ci->check_voucher_id = $cv->id;
                $ci->name = $request->cv_item_group[$i]['particular_item'];
                $ci->amt = $request->cv_item_group[$i]['particular_amt'];
                $ci->save();
            }

            if ($cv->status == 'draft') {
                $cv->drafted_date = date('Y-m-d H:i:s');
                $cv->save();

                activity()
                ->performedOn($cv)
                ->useLog('chv')
                ->causedBy(auser()->id)
                ->log('draft');
            } else {
                $cv->submitted_date = date('Y-m-d H:i:s');
                $cv->save();

                activity()
                    ->performedOn($cv)
                    ->useLog('chv')
                    ->causedBy(auser()->id)
                    ->log('submitted');
            }

            DB::commit();
            $status_msg = [
                'draft' => 'Check Voucher entry saved as draft!',
                'submitted' => 'Check Voucher entry saved and is submitted for review!',
            ];

            return redirect()->route('portal.check-vouchers.show', vaultin($cv->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.check-vouchers.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show($cipher)
    {
        $org = auser()->organization;
        $cv = CheckVoucher::organizationWide()->whereCode(vaultout($cipher))->first();

        if ($cv && $cv->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.check-vouchers.index'), 'name'=>'Check Vouchers'],
                ['name'=>   'Check Voucher Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();

            $activities = Activity::where('subject_type', CheckVoucher::class)
                ->where('subject_id', $cv->id)
                ->get();

            return view('portal.outflows.check-vouchers.show', compact(
                'breadcrumbs',
                'org',
                'cv',
                'cipher',
                'paymentRequests',
                'activities'
            ));
        } else {
            return redirect()->route('portal.check-vouchers.index')
                ->with('danger', 'Invalid check voucher entry..');
        }
    }

    public function destroy($id)
    {
        $CheckVoucher = CheckVoucher::findOrFail($id);
        $CheckVoucher->delete();
    }
}
