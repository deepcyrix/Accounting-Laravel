<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CashItem;
use App\Models\Outflows\PaymentRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CashVoucherStoreRequest;
use Illuminate\Http\Request;
use DB;

class CashVoucherController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', CashVoucher::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Cash Vouchers for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $cashVouchers = CashVoucher::organizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.cash-vouchers.table', compact('cashVouchers'));
        }

        return view('portal.outflows.cash-vouchers.index', compact('breadcrumbs', 'cashVouchers', 'search'));
    }

    public function create(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.cash-vouchers.index'), 'name'=>'Cash Vouchers'],
            ['name'=> 'Create Cash Voucher Entry for ' . $org->name],
        ];

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode($request->prid)->first();
            $prid = $pr->id;
        }

        return view('portal.outflows.cash-vouchers.create', compact('breadcrumbs', 'org', 'prid', 'pr'));
    }

    public function store(CashVoucherStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $cv = new CashVoucher();

            $cv->payment_request_id = $request->prid ?? null;

            $cv->organization_id = $org->id;
            $cv->creator_id = auser()->id;
            $cv->date = $request->request_date;
            $cv->receiver = $request->receiver;
            $cv->address = $request->address;
            $cv->payee = $request->payee;
            $cv->total_amt = $request->total_amt;
            $cv->status = $request->status;
            $cv->save();

            $count = count($request->cv_item_group);
            for ($i = 0; $i < $count; $i++) {
                $ci = new CashItem();
                $ci->organization_id = $org->id;
                $ci->cash_voucher_id = $cv->id;
                $ci->name = $request->cv_item_group[$i]['particular_item'];
                $ci->amt = $request->cv_item_group[$i]['particular_amt'];
                $ci->save();
            }

            if ($cv->status == 'draft') {
                $cv->drafted_date = date('Y-m-d H:i:s');
                $cv->save();
            } else {
                // $recipient = User::find($request->reviewer_id);
                $cv->submitted_date = date('Y-m-d H:i:s');
                $cv->save();
                activity()
                    ->performedOn($cv)
                    ->useLog('cv')
                    ->causedBy(auser()->id)
                    ->log('submitted');
                // $details = [
                //     'full_name' => $recipient->full_name,
                //     'code' => $cv->code,
                // ];
                // dispatch(new SendSubmittedCashVoucherEmail($recipient->email, $details));
                // Notification::send($recipient, new CashVoucherForApprovalNotification($cv));
            }
            DB::commit();
            $status_msg = [
                'draft' => 'Cash Voucher entry saved as draft!',
                'submitted' => 'Cash Voucher entry saved and is saved for printing!',
            ];
            return redirect()->route('portal.cash-vouchers.show', $cv->code)->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('portal.cash-vouchers.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $code)
    {
        $org = auser()->organization;
        $cv = CashVoucher::organizationWide()->whereCode($code)->first();

        if ($cv && $cv->client_id == auser()->client_id) {
            $appStatuses = ['submitted', 'reviewed', 'approved'];
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.cash-vouchers.index'), 'name'=>'Cash Vouchers'],
                ['name'=>   'Cash Voucher Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();

            return view('portal.outflows.cash-vouchers.show', compact(
                'appStatuses',
                'breadcrumbs',
                'org',
                'cv',
                'paymentRequests'
            ));
        } else {
            return redirect()->route('portal.cash-vouchers.index')
                ->with('danger', 'Invalid cash voucher entry..');
        }
    }

    public function destroy($id)
    {
        $cashVouchers = CashVoucher::organizationWide()
            ->whereId($id)->delete();
    }
}
