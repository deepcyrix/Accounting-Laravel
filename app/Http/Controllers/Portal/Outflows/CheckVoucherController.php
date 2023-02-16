<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CheckVoucherStoreRequest;
use App\Models\Activity;
use App\Models\Bank;
use App\Models\MediaFile;
use App\Models\Outflows\CheckItem;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Storage;
use Str;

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

        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $checkVouchers = CheckVoucher::organizationWide()
                ->search($search)
                ->whereBetween('date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }            
        
        $request->session()->put('checkVouchers', $checkVouchers);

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

            $model = $cv;
            $steps = [
                ['status' => 'draft', 'date' => humanify($model->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($model->submitted_date), 'display' => 'For Printing'],
                ['status' => 'uploaded', 'date' => humanify($model->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                ['status' => 'approved', 'date' => humanify($model->approved_date), 'display' => 'Closed'],
            ];

            return view('portal.outflows.check-vouchers.show', compact(
                'breadcrumbs',
                'org',
                'cv',
                'cipher',
                'steps',
                'paymentRequests',
                'activities'
            ));
        } else {
            return redirect()->route('portal.check-vouchers.index')
                ->with('danger', 'Invalid check voucher entry..');
        }
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
        ]);

        $cv = CheckVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'uploaded';
            $cv->uploaded_date = date('Y-m-d H:i:s');

            $uuid = Str::uuid();
            $cv->uuid = $uuid;
            if (request()->hasFile('entity_upload_file')) {
                $cvff = $cv->attachments()->whereType('ff')->first();
                if ($cvff && Storage::disk('attachments')->exists($cvff->attachment)) {
                    Storage::disk('attachments')->delete($cvff->attachment);
                }

                $file = request()->file('entity_upload_file');
                $filename = $cv->organization->code . '/check-vouchers/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('attachments', $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                ]);
                $cv->attachments()->save($media);
            }
            $cv->save();

            activity()
                ->performedOn($cv)
                ->useLog('chv')
                ->causedBy(auser()->id)
                ->log('uploaded');
        }

        return redirect()->route('portal.check-vouchers.show', $cipher)->withSuccess('Check Voucher form file has been uploaded.');
    }

    public function approve($cipher)
    {
        $cv = CheckVoucher::whereCode($cipher)->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'approved';
            $cv->approved_date = date('Y-m-d H:i:s');
            $cv->save();
            activity()
                ->performedOn($cv)
                ->useLog('chv')
                ->causedBy(auser()->id)
                ->log('approved');
        }

        return redirect()->route('portal.check-vouchers.show', $cipher)->withSuccess('Check Voucher entry has been approved.');
    }

    public function destroy($id)
    {
        $cv = CheckVoucher::findOrFail($id);
        $cv->delete();
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $entries = CheckVoucher::find($bulkids);
        foreach ($entries as $cv) {
            if ($cv->checkItems) {
                $cv->checkItems()->delete();
            }
            $cv->delete();

            activity()
                ->performedOn($cv)
                ->useLog('chv')
                ->causedBy(auser()->id)
                ->log('batch deleted');
        }

        return redirect()->route('portal.check-vouchers.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
