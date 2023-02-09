<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Models\Activity;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CashVoucherStoreRequest;
use App\Models\Outflows\CashItem;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\PaymentRequest;
use DB;
use Illuminate\Http\Request;
use Str;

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
            $pr = PaymentRequest::whereCode(vaultout($request->prid))->first();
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

            return redirect()->route('portal.cash-vouchers.show', vaultin($cv->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.cash-vouchers.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
        ]);

        $cv = CashVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'uploaded';
            $cv->uploaded_date = date('Y-m-d H:i:s');

            $uuid = Str::uuid();
            $cv->uuid = $uuid;
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('cash-vouchers/' . $cv->organization->code, $path, 's3');
                $cv->attachment = $path;
            }
            $cv->save();

            activity()
                ->performedOn($cv)
                ->useLog('cv')
                ->causedBy(auser()->id)
                ->log('uploaded');
        }

        return redirect()->route('portal.cash-vouchers.show', $cipher)->withSuccess('Cash Advance offline file has been uploaded.');
    }

    public function approve($cipher)
    {
        $cv = CashVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'approved';
            $cv->approved_date = date('Y-m-d H:i:s');
            $cv->save();
            activity()
                ->performedOn($cv)
                ->useLog('cv')
                ->causedBy(auser()->id)
                ->log('approved');
        }

        return redirect()->route('portal.cash-vouchers.show', $cipher)->withSuccess('Cash Advance entry has been approved.');
    }

    public function show($cipher)
    {
        $org = auser()->organization;
        $cv = CashVoucher::organizationWide()->whereCode(vaultout($cipher))->first();

        if ($cv && $cv->organization_id == auser()->active_organization_id) {
            $appStatuses = ['submitted', 'reviewed', 'approved'];
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.cash-vouchers.index'), 'name'=>'Cash Vouchers'],
                ['name'=>   'Cash Voucher Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();

            $activities = Activity::where('subject_type', CashVoucher::class)
                ->where('subject_id', $cv->id)
                ->get();

            return view('portal.outflows.cash-vouchers.show', compact(
                'appStatuses',
                'breadcrumbs',
                'org',
                'cv',
                'cipher',
                'paymentRequests',
                'activities'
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
