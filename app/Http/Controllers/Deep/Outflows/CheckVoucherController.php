<?php

namespace App\Http\Controllers\Deep\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\CheckVoucherStoreRequest;
use App\Models\Activity;
use App\Models\Bank;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\Outflows\CheckItem;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Vendor;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Storage;

class CheckVoucherController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', CheckVoucher::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => "/", 'name'=>"Home"],
            ['name' => 'Check Vouchers for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $checkVouchers = CheckVoucher::organizationWide()
            ->search($search)
            ->latest();

        $checkVouchers = setSessionDateRangePaginate($request, 'checkVouchers', $checkVouchers, 'date');

        if ($request->ajax()) {
            return view('deep.outflows.check-vouchers.table', compact('checkVouchers'));
        }

        return view('deep.outflows.check-vouchers.index', compact('breadcrumbs', 'checkVouchers', 'search'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', CheckVoucher::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>"Home"],
            ['name'=> "Documents"],
            ['link'=> route('deep.check-vouchers.index'), 'name'=>'Check Vouchers'],
            ['name'=> 'Create Check Voucher Entry for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'check-vouchers')->get()->sortBy('level');
        $payees = Vendor::organizationWide()->get();

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(vaultout($request->prid))->first();
            $prid = $pr->id;
        }

        $banks = Bank::all();

        return view(userSide() . '.outflows.check-vouchers.create', compact('banks', 'breadcrumbs', 'organization', 'payees', 'prid', 'pr', 'signatories'));
    }

    public function store(CheckVoucherStoreRequest $request)
    {
        $this->authorize('create', CheckVoucher::class);
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $cv = new CheckVoucher();

            $cv->payment_request_id = $request->prid ?? null;

            $cv->organization_id = $organization->id;
            $cv->creator_id = auser()->id;
            $cv->date = $request->request_date;
            $cv->status = $request->status;
            $cv->payee_id = getPayee($request->payee);
            $cv->bank_id = $request->bank_id;
            $cv->check_num = $request->check_num;
            $cv->check_date = $request->check_date;
            $cv->total_amt = $request->total_amt;
            // $cv->total_debit = $request->total_debit;
            // $cv->total_credit = $request->total_credit;
            $cv->receiver = $request->receiver;
            $cv->save();
            createSignatories($cv, $request);

            $count = count($request->cv_item_group);
            for ($i = 0; $i < $count; $i++) {
                $ci = new CheckItem();
                $ci->organization_id = $organization->id;
                $ci->check_voucher_id = $cv->id;
                $ci->name = $request->cv_item_group[$i]['particular_item'];
                $ci->amt = $request->cv_item_group[$i]['particular_amt'];
                $ci->save();
            }

            if ($cv->status == 'draft') {
                $cv->drafted_date = date('Y-m-d H:i:s');
                $cv->save();
                tracelog($cv, 'draft');
            } else {
                $cv->submitted_date = date('Y-m-d H:i:s');
                $cv->save();
                tracelog($cv, 'submitted');
            }

            DB::commit();
            $status_msg = [
                'draft' => 'Check Voucher entry saved as draft!',
                'submitted' => 'Check Voucher entry saved and is submitted for review!',
            ];

            return redirect()->route('deep.check-vouchers.show', vaultin($cv->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.check-vouchers.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show($cipher)
    {
        $organization = auser()->organization;
        $cv = CheckVoucher::organizationWide()->whereCode(vaultout($cipher))->first();
        $this->authorize('view', $cv, CheckVoucher::class);

        if ($cv && $cv->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>"Home"],
                ['name'=> "Documents"],
                ['link'=> route('deep.check-vouchers.index'), 'name'=>'Check Vouchers'],
                ['name'=>   'Check Voucher Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();
            if ($cv->signatories->count() > 0) {
                $signatories = $cv->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->where('document_type', 'check-vouchers')->get()->sortBy('level');
            }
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

            return view(userSide() . '.outflows.check-vouchers.show', compact(
                'breadcrumbs',
                'organization',
                'signatories',
                'cv',
                'cipher',
                'steps',
                'paymentRequests',
                'activities'
            ));
        } else {
            return redirect()->route('deep.check-vouchers.index')
                ->with('danger', 'Invalid check voucher entry..');
        }
    }

    public function edit(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>"Home"],
            ['name'=> "Documents"],
            ['link'=> route('deep.check-vouchers.index'), 'name'=>'Check Vouchers'],
            ['name'=> 'Edit Check Voucher Entry for ' . $organization->name],
        ];

        $payees = Vendor::organizationWide()->get();

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(vaultout($request->prid))->first();
            $prid = $pr->id;
        }

        $banks = Bank::all();

        $checkVoucher = CheckVoucher::organizationWide()->whereCode(vaultout($cipher))->first();
        $this->authorize('update', $checkVoucher, CheckVoucher::class);

        if ($checkVoucher && $checkVoucher->status == 'draft' && $checkVoucher->organization_id == auser()->active_organization_id) {
            return view(
                'deep.outflows.check-vouchers.edit',
                compact('banks', 'breadcrumbs', 'organization', 'payees', 'prid', 'pr', 'checkVoucher')
            );
        } else {
            return redirect()->back()
                ->withDanger("Invalid action..");
        }
    }

    public function update(CheckVoucherStoreRequest $request, $cipher)
    {
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $cv = CheckVoucher::organizationWide()->whereCode(vaultout($cipher))->first();
            $this->authorize('update', $cv, CheckVoucher::class);

            $cv->payment_request_id = $request->prid ?? null;

            $cv->organization_id = $organization->id;
            $cv->creator_id = auser()->id;
            $cv->date = $request->request_date;
            $cv->status = $request->status;
            $cv->payee_id = getPayee($request->payee);
            $cv->bank_id = $request->bank_id;
            $cv->check_num = $request->check_num;
            $cv->check_date = $request->check_date;
            $cv->total_amt = $request->total_amt;
            // $cv->total_debit = $request->total_debit;
            // $cv->total_credit = $request->total_credit;
            $cv->receiver = $request->receiver;
            $cv->save();

            // Get the IDs of the CheckItems that are included in the request
            $particularIds = collect($request->cv_item_group)->pluck('particular_id')->filter();

            // Delete the CheckItems that are not in the request
            CheckItem::where('check_voucher_id', $cv->id)
                ->whereNotIn('id', $particularIds)
                ->delete();

            $count = count($request->cv_item_group);
            for ($i = 0; $i < $count; $i++) {
                $ci = CheckItem::updateOrCreate(
                    ['id' => $request->cv_item_group[$i]['particular_id'] ?? ''],
                    [
                        'organization_id' => $organization->id,
                        'check_voucher_id' => $cv->id,
                        'name' => $request->cv_item_group[$i]['particular_item'],
                        'amt' => $request->cv_item_group[$i]['particular_amt'],
                    ]
                );
            }

            if ($cv->status == 'draft') {
                $cv->drafted_date = date('Y-m-d H:i:s');
                $cv->save();
                tracelog($cv, 'drafted');
            } else {
                $cv->submitted_date = date('Y-m-d H:i:s');
                $cv->save();
                tracelog($cv, 'submitted');
            }

            DB::commit();
            $status_msg = [
                'draft' => 'Check Voucher entry saved as draft!',
                'submitted' => 'Check Voucher entry saved and is submitted for review!',
            ];

            return redirect()->route('deep.check-vouchers.show', vaultin($cv->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.check-vouchers.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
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
                    'creator_id' => auser()->id,
                ]);
                $cv->attachments()->save($media);
            }
            $cv->save();
            tracelog($cv, 'uploaded');
            Notification::send($cv->creator, new StatusChangedNotification($cv));
        }

        return redirect()->route('deep.check-vouchers.show', $cipher)->withSuccess('Check Voucher form file has been uploaded.');
    }

    public function approve($cipher)
    {
        $cv = CheckVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'approved';
            $cv->approved_date = date('Y-m-d H:i:s');
            $cv->save();
            tracelog($cv, 'approved');
            Notification::send($cv->creator, new StatusChangedNotification($cv));
        }

        return redirect()->route('deep.check-vouchers.show', $cipher)->withSuccess('Check Voucher entry has been approved.');
    }

    public function destroy($id)
    {
        $cv = CheckVoucher::findOrFail($id);
        $this->authorize('delete', $cv, CheckVoucher::class);
        $cv->delete();

        return redirect()->route('deep.check-vouchers.index')
        ->withSuccess('Check Voucher entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', CheckVoucher::class);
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
            tracelog($cv, 'batch deleted');
        }

        return redirect()->route('deep.check-vouchers.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', CheckVoucher::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>"Home"],
            ['name'=>"Documents"],
            ['link'=> route('deep.check-vouchers.index'), 'name'=>'Check Vouchers'],
            ['name'=>'Check Voucher Archives for ' . $organization->name],
        ];
        $search = $request->get('search', '');

        $checkVouchers = CheckVoucher::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.outflows.check-vouchers.table', compact('checkVouchers'));
        }

        return view('deep.outflows.check-vouchers.archives', compact('breadcrumbs', 'checkVouchers'));
    }

    public function forceDelete($id)
    {
        $checkVoucher = CheckVoucher::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $checkVoucher, CheckVoucher::class);

        $checkVoucher->forceDelete();

        return redirect()->route('deep.check-vouchers.archives')
                ->withSuccess('Check Voucher entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('force-delete-any', CheckVoucher::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $checkVouchers = CheckVoucher::withTrashed()->find($bulkids);
        foreach ($checkVouchers as $lq) {
            $lq->forceDelete();
        }

        return redirect()->route('deep.check-vouchers.archives')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $cv = CheckVoucher::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $cv, CheckVoucher::class);
        if ($cv->hasExistingRelatedToPaymentRequest()) {
            return redirect()->route('deep.check-vouchers.archives')
                ->with('warning', 'Check Voucher entry cannot be restored!');
        }
        $cv->restore();

        return redirect()->route('deep.check-vouchers.archives')
            ->withSuccess('Check Voucher entry has been restored successfully!');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', CheckVoucher::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $checkVouchers = CheckVoucher::withTrashed()->find($bulkids);
        foreach ($checkVouchers as $lq) {
            if ($lq->hasExistingRelatedToPaymentRequest()) {
                return redirect()->route('deep.check-vouchers.archives')
                    ->with('warning', 'Check Voucher entry ' . $lq->code . ' cannot be restored!');
            }
            $lq->restore();
        }

        return redirect()->route('deep.check-vouchers.archives')
            ->withSuccess('Selected entries have been restored!');
    }

    public function submit($cipher)
    {
        $cv = CheckVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'submitted';
            $cv->submitted_date = date('Y-m-d H:i:s');
            $cv->save();
            tracelog($cv, 'submitted');
            Notification::send($cv->creator, new StatusChangedNotification($cv));
        }

        return redirect()->route('deep.check-vouchers.show', vaultin($cv->code))->withSuccess('Check Voucher Entry has been submitted for printing.');
    }
}
