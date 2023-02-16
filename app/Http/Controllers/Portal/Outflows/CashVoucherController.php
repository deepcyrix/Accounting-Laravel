<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CashVoucherStoreRequest;
use App\Models\Activity;
use App\Models\MediaFile;
use App\Models\Outflows\CashItem;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Storage;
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

        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $cashVouchers = CashVoucher::organizationWide()
                ->search($search)
                ->whereBetween('date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }
        $request->session()->put('cashVouchers', $cashVouchers);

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
                $cv->submitted_date = date('Y-m-d H:i:s');
                $cv->save();
                activity()
                    ->performedOn($cv)
                    ->useLog('cav')
                    ->causedBy(auser()->id)
                    ->log('submitted');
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
                $cvff = $cv->attachments()->whereType('ff')->first();
                if ($cvff && Storage::disk('attachments')->exists($cvff->attachment)) {
                    Storage::disk('attachments')->delete($cvff->attachment);
                }

                $file = request()->file('entity_upload_file');
                $filename = $cv->organization->code . '/cash-vouchers/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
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
                ->useLog('cav')
                ->causedBy(auser()->id)
                ->log('uploaded');
        }

        return redirect()->route('portal.cash-vouchers.show', $cipher)->withSuccess('Cash Voucher form file has been uploaded.');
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
                ->useLog('cav')
                ->causedBy(auser()->id)
                ->log('approved');
        }

        return redirect()->route('portal.cash-vouchers.show', $cipher)->withSuccess('Cash Voucher entry has been approved.');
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

            $model = $cv;
            $steps = [
                ['status' => 'draft', 'date' => humanify($model->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($model->submitted_date), 'display' => 'For Printing'],
                ['status' => 'uploaded', 'date' => humanify($model->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                ['status' => 'approved', 'date' => humanify($model->approved_date), 'display' => 'Closed'],
            ];

            return view('portal.outflows.cash-vouchers.show', compact(
                'appStatuses',
                'breadcrumbs',
                'org',
                'cv',
                'cipher',
                'steps',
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
        $cv = CashVoucher::findOrFail($id);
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
        $entries = CashVoucher::find($bulkids);
        foreach ($entries as $cv) {
            if ($cv->cashItems) {
                $cv->cashItems()->delete();
            }
            $cv->delete();

            activity()
                ->performedOn($cv)
                ->useLog('cav')
                ->causedBy(auser()->id)
                ->log('batch deleted');
        }

        return redirect()->route('portal.cash-vouchers.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
