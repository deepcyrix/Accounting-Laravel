<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\PettyCashItem;
use App\Models\Activity;
use App\Http\Requests\Portal\PcvStoreRequest;
use DB;
use Illuminate\Http\Request;
use Str;

class PettyCashVoucherController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', PettyCashVoucher::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Petty Cash Vouchers for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $pettyCashVouchers = PettyCashVoucher::organizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.petty-cash-vouchers.table', compact('pettyCashVouchers'));
        }

        return view('portal.outflows.petty-cash-vouchers.index', compact('breadcrumbs', 'pettyCashVouchers', 'search'));
    }

    public function create(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.petty-cash-vouchers.index'), 'name'=>'Petty Cash Vouchers'],
            ['name'=> 'Create Petty Cash Voucher Entry for ' . $org->name],
        ];

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(vaultout($request->prid))->first();
            $prid = $pr->id;
        }

        return view('portal.outflows.petty-cash-vouchers.create', compact('breadcrumbs', 'org', 'prid', 'pr'));
    }

    public function store(PcvStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $pcv = new PettyCashVoucher();

            $pcv->payment_request_id = $request->prid ?? null;

            $pcv->organization_id = $org->id;
            $pcv->creator_id = auser()->id;
            $pcv->date = $request->request_date;
            $pcv->payor = $request->payor;
            $pcv->payee = $request->payee;
            $pcv->total_amt = $request->total_amt;
            $pcv->status = $request->status;
            $pcv->save();

            $count = count($request->cv_item_group);
            for ($i = 0; $i < $count; $i++) {
                $ci = new PettyCashItem();
                $ci->organization_id = $org->id;
                $ci->petty_cash_voucher_id = $pcv->id;
                $ci->name = $request->cv_item_group[$i]['particular_item'];
                $ci->amt = $request->cv_item_group[$i]['particular_amt'];

                $strFile = 'cv_item_group.' . $i . '.attachment';
                if ($request->has($strFile)) {
                    $uuid = Str::uuid();
                    $ci->uuid = $uuid;
                    if ($request->hasFile($strFile)) {
                        $file = $request->file($strFile);
                        $filename = str_replace(' ', '_', $uuid) . '.' . $file->getClientOriginalExtension();
                        $path = '/' . $org->code . '/' . date('Y') . '/' . date('Y.m') . '/pettycashes/' . $filename;
                        $request->cv_item_group[$i]['attachment']->storeAs('attachments', $path);
                        $ci->attachment = $path;
                    }
                }
                $ci->save();
            }

            if ($pcv->status == 'draft') {
                $pcv->drafted_date = date('Y-m-d H:i:s');
                $pcv->save();
                activity()
                    ->performedOn($pcv)
                    ->useLog('pcv')
                    ->causedBy(auser()->id)
                    ->log('drafted');
            } else {
                // $recipient = User::find($request->reviewer_id);
                $pcv->submitted_date = date('Y-m-d H:i:s');
                $pcv->save();
                activity()
                    ->performedOn($pcv)
                    ->useLog('pcv')
                    ->causedBy(auser()->id)
                    ->log('submitted');
                // $details = [
                //     'full_name' => $recipient->full_name,
                //     'code' => $pcv->code,
                // ];
                // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
                // Notification::send($recipient, new CashAdvanceForApprovalNotification($ca));
            }
            DB::commit();
            $status_msg = [
                'draft' => 'Petty Cash Voucher entry saved as draft!',
                'submitted' => 'Petty Cash Voucher entry saved and is submitted for review!',
            ];

            return redirect()->route('portal.petty-cash-vouchers.show', vaultin($pcv->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.petty-cash-vouchers.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show($cipher)
    {
        $org = auser()->organization;
        $cv = PettyCashVoucher::organizationWide()->whereCode(vaultout($cipher))->first();

        if ($cv && $cv->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.petty-cash-vouchers.index'), 'name'=>'Petty Cash Vouchers'],
                ['name'=>   'Petty Cash Voucher Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();
            $activities = Activity::where('subject_type', PettyCashVoucher::class)->where('subject_id', $cv->id)->get();

            return view('portal.outflows.petty-cash-vouchers.show', compact(
                'breadcrumbs',
                'activities',
                'org',
                'cv',
                'cipher',
                'paymentRequests'
            ));
        } else {
            return redirect()->route('portal.petty-cash-vouchers.index')
                ->withDanger('Invalid cash voucher entry..');
        }
    }

    public function destroy($id)
    {
        $pettyCashVouchers = PettyCashVoucher::organizationWide()
            ->whereId($id)->delete();
    }
}
