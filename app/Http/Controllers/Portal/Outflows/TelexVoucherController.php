<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\TelexVoucherStoreRequest;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\TelexItem;
use App\Models\Outflows\TelexVoucher;
use App\Models\Vendor;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Storage;

class TelexVoucherController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', TelexVoucher::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Telex Vouchers for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $telexVouchers = TelexVoucher::organizationWide()
            ->search($search)
            ->latest();

        $telexVouchers = setSessionDateRangePaginate($request, 'telexVouchers', $telexVouchers, 'date');

        if ($request->ajax()) {
            return view('portal.outflows.telex-vouchers.table', compact('telexVouchers'));
        }

        return view('portal.outflows.telex-vouchers.index', compact('breadcrumbs', 'telexVouchers', 'search'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', TelexVoucher::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.telex-vouchers.index'), 'name'=>'Telex Vouchers'],
            ['name'=> 'Create Telex Voucher Entry for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'telex-vouchers')->get()->sortBy('level');
        $payees = Vendor::organizationWide()->get();

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(vaultout($request->prid))->first();
            $prid = $pr->id;
        }

        return view(userSide() . '.outflows.telex-vouchers.create', compact('breadcrumbs', 'organization', 'payees', 'prid', 'pr', 'signatories'));
    }

    public function store(TelexVoucherStoreRequest $request)
    {
        $this->authorize('create', TelexVoucher::class);
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $cv = new TelexVoucher();

            $cv->payment_request_id = $request->prid ?? null;

            $cv->organization_id = $organization->id;
            $cv->creator_id = auser()->id;
            $cv->date = $request->request_date;
            $cv->receiver = $request->receiver;
            $cv->address = $request->address;
            $cv->payee_id = getPayee($request->payee);
            $cv->total_amt = $request->total_amt;
            $cv->status = $request->status;
            $cv->save();
            createSignatories($cv, $request);

            $count = count($request->cv_item_group);
            for ($i = 0; $i < $count; $i++) {
                $ci = new TelexItem();
                $ci->organization_id = $organization->id;
                $ci->telex_voucher_id = $cv->id;
                $ci->name = $request->cv_item_group[$i]['particular_item'];
                $ci->amt = $request->cv_item_group[$i]['particular_amt'];
                $ci->save();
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
                'draft' => 'Telex Voucher entry saved as draft!',
                'submitted' => 'Telex Voucher entry saved and is saved for printing!',
            ];

            return redirect()->route('portal.telex-vouchers.show', vaultin($cv->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.telex-vouchers.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function edit(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.telex-vouchers.index'), 'name'=>'Telex Vouchers'],
            ['name'=> 'Edit Telex Voucher Entry for ' . $organization->name],
        ];

        $payees = Vendor::organizationWide()->get();

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(vaultout($request->prid))->first();
            $prid = $pr->id;
        }

        $telexVoucher = TelexVoucher::organizationWide()
            ->whereCode(vaultout($cipher))
            ->lockForUpdate()->first();
        $this->authorize('update', $telexVoucher, TelexVoucher::class);

        if ($telexVoucher && $telexVoucher->status == 'draft' && $telexVoucher->organization_id == auser()->active_organization_id) {
            return view(
                'portal.outflows.telex-vouchers.edit',
                compact('breadcrumbs', 'organization', 'payees', 'prid', 'pr', 'telexVoucher')
            );
        } else {
            return redirect()->back()
                ->withDanger('Invalid action..');
        }
    }

    public function update(TelexVoucherStoreRequest $request, $cipher)
    {
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $cv = TelexVoucher::organizationWide()->whereCode(vaultout($cipher))->first();
            $this->authorize('update', $cv, TelexVoucher::class);
            $cv->payment_request_id = $request->prid ?? null;

            $cv->organization_id = $organization->id;
            $cv->creator_id = auser()->id;
            $cv->date = $request->request_date;
            $cv->receiver = $request->receiver;
            $cv->address = $request->address;
            $cv->payee_id = getPayee($request->payee);
            $cv->total_amt = $request->total_amt;
            $cv->status = $request->status;
            $cv->save();

            $count = count($request->cv_item_group);

            // Get the IDs of the TelexItems that are included in the request
            $particularIds = collect($request->cv_item_group)->pluck('particular_id')->filter();

            // Delete the TelexItems that are not in the request
            TelexItem::where('telex_voucher_id', $cv->id)
                ->whereNotIn('id', $particularIds)
                ->delete();

            for ($i = 0; $i < $count; $i++) {
                $ci = TelexItem::updateOrCreate(
                    ['id' => $request->cv_item_group[$i]['particular_id'] ?? ''],
                    [
                        'organization_id' => $organization->id,
                        'telex_voucher_id' => $cv->id,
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
                'draft' => 'Telex Voucher entry saved as draft!',
                'submitted' => 'Telex Voucher entry saved and is saved for printing!',
            ];

            return redirect()->route('portal.telex-vouchers.show', vaultin($cv->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.telex-vouchers.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        $cv = TelexVoucher::whereCode(vaultout($cipher))->firstOrFail();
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
                $filename = $cv->organization->code . '/telex-vouchers/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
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

        return redirect()->route('portal.telex-vouchers.show', $cipher)->withSuccess('Telex Voucher form file has been uploaded.');
    }

    public function approve($cipher)
    {
        $cv = TelexVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'approved';
            $cv->approved_date = date('Y-m-d H:i:s');
            $cv->save();
            tracelog($cv, 'approved');
            Notification::send($cv->creator, new StatusChangedNotification($cv));
        }

        return redirect()->route('portal.telex-vouchers.show', $cipher)->withSuccess('Telex Voucher entry has been approved.');
    }

    public function show($cipher)
    {
        $organization = auser()->organization;
        $cv = TelexVoucher::organizationWide()->whereCode(vaultout($cipher))->first();
        $this->authorize('view', $cv, TelexVoucher::class);

        if ($cv && $cv->organization_id == auser()->active_organization_id) {
            $appStatuses = ['submitted', 'reviewed', 'approved'];
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.telex-vouchers.index'), 'name'=>'Telex Vouchers'],
                ['name'=>   'Telex Voucher Entry details'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();
            if ($cv->signatories->count() > 0) {
                $signatories = $cv->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->where('document_type', 'telex-vouchers')->get()->sortBy('level');
            }
            $activities = Activity::where('subject_type', TelexVoucher::class)
                ->where('subject_id', $cv->id)
                ->get();

            $model = $cv;
            $steps = [
                ['status' => 'draft', 'date' => humanify($model->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($model->submitted_date), 'display' => 'For Printing'],
                ['status' => 'uploaded', 'date' => humanify($model->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                ['status' => 'approved', 'date' => humanify($model->approved_date), 'display' => 'Closed'],
            ];

            return view('portal.outflows.telex-vouchers.show', compact(
                'appStatuses',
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
            return redirect()->route('portal.telex-vouchers.index')
                ->with('danger', 'Invalid telex voucher entry..');
        }
    }

    public function destroy($id)
    {
        $cv = TelexVoucher::findOrFail($id);
        $this->authorize('delete', $cv, TelexVoucher::class);
        $cv->delete();

        return redirect()->route('portal.telex-vouchers.index')
                ->with('success', 'Telex Voucher entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', TelexVoucher::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $entries = TelexVoucher::find($bulkids);
        foreach ($entries as $cv) {
            if ($cv->telexItems) {
                $cv->telexItems()->delete();
            }
            $cv->delete();
            tracelog($cv, 'deleted');
        }

        return redirect()->route('portal.telex-vouchers.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', TelexVoucher::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.telex-vouchers.index'), 'name'=>'Telex Vouchers'],
            ['name'=>'Telex Voucher Archives for ' . $organization->name],
        ];
        $search = $request->get('search', '');

        $telexVouchers = TelexVoucher::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.telex-vouchers.table', compact('telexVouchers'));
        }

        return view('portal.outflows.telex-vouchers.archives', compact('breadcrumbs', 'telexVouchers'));
    }

    public function forceDelete($id)
    {
        $telexVoucher = TelexVoucher::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $telexVoucher, TelexVoucher::class);

        $telexVoucher->forceDelete();

        return redirect()->route('portal.telex-vouchers.archives')
                ->withSuccess('Telex Voucher entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('force-delete-any', TelexVoucher::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $telexVouchers = TelexVoucher::withTrashed()->find($bulkids);
        foreach ($telexVouchers as $lq) {
            $lq->forceDelete();
        }

        return redirect()->route('portal.telex-vouchers.archives')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $cv = TelexVoucher::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $cv, TelexVoucher::class);
        if ($cv->hasExistingRelatedToPaymentRequest()) {
            return redirect()->route('portal.telex-vouchers.archives')
                ->with('warning', 'Telex Voucher entry cannot be restored!');
        }
        $cv->restore();

        return redirect()->route('portal.telex-vouchers.archives')
            ->withSuccess('Telex Voucher entry has been restored successfully!');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', TelexVoucher::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $telexVouchers = TelexVoucher::withTrashed()->find($bulkids);
        foreach ($telexVouchers as $lq) {
            if ($lq->hasExistingRelatedToPaymentRequest()) {
                return redirect()->route('portal.telex-vouchers.archives')
                    ->with('warning', 'Telex Voucher entry ' . $lq->code . ' cannot be restored!');
            }
            $lq->restore();
        }

        return redirect()->route('portal.telex-vouchers.archives')
            ->withSuccess('Selected entries have been restored!');
    }

    public function submit($cipher)
    {
        $cv = TelexVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'submitted';
            $cv->submitted_date = date('Y-m-d H:i:s');
            $cv->save();
            tracelog($cv, 'submitted');
            Notification::send($cv->creator, new StatusChangedNotification($cv));
        }

        return redirect()->route('portal.telex-vouchers.show', vaultin($cv->code))->withSuccess('Telex Voucher Entry has been submitted for printing.');
    }
}
