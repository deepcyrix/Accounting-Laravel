<?php

namespace App\Http\Controllers\Deep\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\PcvStoreRequest;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashItem;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Vendor;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Storage;

class PettyCashVoucherController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', PettyCashVoucher::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Petty Cash Vouchers for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $pettyCashVouchers = PettyCashVoucher::organizationWide()
            ->search($search)
            ->latest();

        $pettyCashVouchers = setSessionDateRangePaginate($request, 'pettyCashVouchers', $pettyCashVouchers, 'date');

        if ($request->ajax()) {
            return view('deep.outflows.petty-cash-vouchers.table', compact('pettyCashVouchers'));
        }

        return view('deep.outflows.petty-cash-vouchers.index', compact('breadcrumbs', 'pettyCashVouchers', 'search'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', PettyCashVoucher::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.petty-cash-vouchers.index'), 'name'=>'Petty Cash Vouchers'],
            ['name'=> 'Create Petty Cash Voucher Entry for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'petty-cash-vouchers')->get()->sortBy('level');
        $payees = Vendor::organizationWide()->get();

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(vaultout($request->prid))->first();
            $prid = $pr->id;
        }

        return view(userSide() . '.outflows.petty-cash-vouchers.create', compact('breadcrumbs', 'organization', 'payees', 'prid', 'pr', 'signatories'));
    }

    public function store(PcvStoreRequest $request)
    {
        $this->authorize('create', PettyCashVoucher::class);
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $pcv = new PettyCashVoucher();

            $pcv->payment_request_id = $request->prid ?? null;

            $pcv->organization_id = $organization->id;
            $pcv->creator_id = auser()->id;
            $pcv->date = $request->request_date;
            $pcv->payor = $request->payor;
            $pcv->payee_id = $request->vendor_id;
            $pcv->total_amt = $request->total_amt;
            $pcv->status = $request->status;
            $pcv->save();
            createSignatories($pcv, $request);

            $count = count($request->cv_item_group);
            for ($i = 0; $i < $count; $i++) {
                $ci = new PettyCashItem();
                $ci->organization_id = $organization->id;
                $ci->petty_cash_voucher_id = $pcv->id;
                $ci->name = $request->cv_item_group[$i]['particular_item'];
                $ci->amt = $request->cv_item_group[$i]['particular_amt'];
                $ci->save();
                $strFile = 'cv_item_group.' . $i . '.attachment';
                if ($request->has($strFile)) {
                    $uuid = Str::uuid();
                    // $ci->uuid = $uuid;
                    if ($request->hasFile($strFile)) {
                        foreach ($ci->attachments()->whereType('sf') as $cisf) {
                            if (Storage::disk('attachments')->exists($cisf->attachment)) {
                                Storage::disk('attachments')->delete($cisf->attachment);
                            }
                        }

                        $file = $request->file($strFile);
                        $filename = $pcv->organization->code . '/petty-cash-vouchers/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                        $path = $filename;
                        $path = $file->storeAs('attachments', $path);
                        // $path = $file->storeAs('attachments', $path);
                        $media = new MediaFile([
                            'name' => $filename,
                            'uuid' => $uuid,
                            'attachment' => $path,
                            'type' => 'sf',
                            'creator_id' => auser()->id,
                        ]);
                        $ci->attachments()->save($media);
                    }
                }
            }

            if ($pcv->status == 'draft') {
                $pcv->drafted_date = date('Y-m-d H:i:s');
                $pcv->save();
                tracelog($pcv, 'drafted');
            } else {
                $pcv->submitted_date = date('Y-m-d H:i:s');
                $pcv->save();
                tracelog($pcv, 'submitted');
            }
            DB::commit();
            $status_msg = [
                'draft' => 'Petty Cash Voucher entry saved as draft!',
                'submitted' => 'Petty Cash Voucher entry saved and is submitted for review!',
            ];

            return redirect()->route('deep.petty-cash-vouchers.show', vaultin($pcv->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.petty-cash-vouchers.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show($cipher)
    {
        $organization = auser()->organization;
        $cv = PettyCashVoucher::organizationWide()->whereCode(vaultout($cipher))->first();
        $this->authorize('view', $cv, PettyCashVoucher::class);

        if ($cv && $cv->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('deep.petty-cash-vouchers.index'), 'name'=>'Petty Cash Vouchers'],
                ['name'=>   'Petty Cash Voucher Entry details'],
            ];

            if ($cv->signatories->count() > 0) {
                $signatories = $cv->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->where('document_type', 'petty-cash-vouchers')->get()->sortBy('level');
            }
            $paymentRequests = PaymentRequest::organizationWide()->get();
            $activities = Activity::where('subject_type', PettyCashVoucher::class)->where('subject_id', $cv->id)->get();

            $model = $cv;
            $steps = [
                ['status' => 'draft', 'date' => humanify($model->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($model->submitted_date), 'display' => 'For Printing'],
                ['status' => 'uploaded', 'date' => humanify($model->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                ['status' => 'approved', 'date' => humanify($model->approved_date), 'display' => 'Closed'],
            ];

            return view(userSide() . '.outflows.petty-cash-vouchers.show', compact(
                'breadcrumbs',
                'activities',
                'organization',
                'signatories',
                'cv',
                'cipher',
                'steps',
                'paymentRequests'
            ));
        } else {
            return redirect()->route('deep.petty-cash-vouchers.index')
                ->withDanger('Invalid petty cash voucher entry..');
        }
    }

    public function edit(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.petty-cash-vouchers.index'), 'name'=>'Petty Cash Vouchers'],
            ['name'=> 'Edit Petty Cash Voucher Entry for ' . $organization->name],
        ];

        $payees = Vendor::organizationWide()->get();

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(vaultout($request->prid))->first();
            $prid = $pr->id;
        }

        $pcv = PettyCashVoucher::organizationWide()->whereCode(vaultout($cipher))->first();
        $this->authorize('update', $pcv, PettyCashVoucher::class);

        if ($pcv && $pcv->status == 'draft' && $pcv->organization_id == auser()->active_organization_id) {
            return view(
                'deep.outflows.petty-cash-vouchers.edit',
                compact('breadcrumbs', 'organization', 'payees', 'prid', 'pr', 'pcv')
            );
        } else {
            return redirect()->back()
                ->withDanger('Invalid action..');
        }
    }

    public function update(PcvStoreRequest $request, $cipher)
    {
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $pcv = PettyCashVoucher::organizationWide()->whereCode(vaultout($cipher))->first();
            $this->authorize('update', $pcv, PettyCashVoucher::class);

            $pcv->payment_request_id = $request->prid ?? null;

            $pcv->organization_id = $organization->id;
            $pcv->creator_id = auser()->id;
            $pcv->date = $request->request_date;
            $pcv->payor = $request->payor;
            $pcv->payee_id = $request->vendor_id;
            $pcv->total_amt = $request->total_amt;
            $pcv->status = $request->status;
            $pcv->save();

            // Get the IDs of the PettyCashItem that are included in the request
            $particularIds = collect($request->cv_item_group)->pluck('particular_id')->filter();

            // Delete the PettyCashItem that are not in the request
            PettyCashItem::where('petty_cash_voucher_id', $pcv->id)
                ->whereNotIn('id', $particularIds)
                ->delete();

            $count = count($request->cv_item_group);
            for ($i = 0; $i < $count; $i++) {
                $ci = PettyCashItem::updateOrCreate(
                    ['id' => $request->cv_item_group[$i]['particular_id'] ?? ''],
                    [
                        'organization_id' => $organization->id,
                        'petty_cash_voucher_id' => $pcv->id,
                        'name' => $request->cv_item_group[$i]['particular_item'],
                        'amt' => $request->cv_item_group[$i]['particular_amt'],
                    ]
                );
                // $ci = new PettyCashItem();
                // $ci->organization_id = $organization->id;
                // $ci->petty_cash_voucher_id = $pcv->id;
                // $ci->name = $request->cv_item_group[$i]['particular_item'];
                // $ci->amt = $request->cv_item_group[$i]['particular_amt'];
                // $ci->save();
                $strFile = 'cv_item_group.' . $i . '.attachment';
                if ($request->has($strFile)) {
                    $uuid = Str::uuid();
                    // $ci->uuid = $uuid;
                    if ($request->hasFile($strFile)) {
                        foreach ($ci->attachments()->whereType('sf') as $cisf) {
                            if (Storage::disk('attachments')->exists($cisf->attachment)) {
                                Storage::disk('attachments')->delete($cisf->attachment);
                            }
                        }

                        $file = $request->file($strFile);
                        $filename = $pcv->organization->code . '/petty-cash-vouchers/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                        $path = $filename;
                        $path = $file->storeAs('attachments', $path);
                        // $path = $file->storeAs('attachments', $path);
                        $media = new MediaFile([
                            'name' => $filename,
                            'uuid' => $uuid,
                            'attachment' => $path,
                            'type' => 'sf',
                            'creator_id' => auser()->id,
                        ]);
                        $ci->attachments()->save($media);
                    }
                }
            }

            if ($pcv->status == 'draft') {
                $pcv->drafted_date = date('Y-m-d H:i:s');
                $pcv->save();
                tracelog($pcv, 'drafted');
            } else {
                $pcv->submitted_date = date('Y-m-d H:i:s');
                $pcv->save();
                tracelog($pcv, 'submitted');
            }
            DB::commit();
            $status_msg = [
                'draft' => 'Petty Cash Voucher entry saved as draft!',
                'submitted' => 'Petty Cash Voucher entry saved and is submitted for review!',
            ];

            return redirect()->route('deep.petty-cash-vouchers.show', vaultin($pcv->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.petty-cash-vouchers.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        $cv = PettyCashVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'uploaded';
            $cv->uploaded_date = date('Y-m-d H:i:s');
            $cv->save();
            $uuid = Str::uuid();
            // $cv->uuid = $uuid;
            if (request()->hasFile('entity_upload_file')) {
                $cvff = $cv->attachments()->whereType('ff')->first();
                if ($cvff && Storage::disk('attachments')->exists($cvff->attachment)) {
                    Storage::disk('attachments')->delete($cvff->attachment);
                }

                $file = request()->file('entity_upload_file');
                $filename = $cv->organization->code . '/petty-cash-vouchers/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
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
            tracelog($cv, 'uploaded');
            Notification::send($cv->creator, new StatusChangedNotification($cv));
        }

        return redirect()->route('deep.petty-cash-vouchers.show', $cipher)->withSuccess('Petty Cash Voucher form file has been uploaded.');
    }

    public function approve($cipher)
    {
        $cv = PettyCashVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'approved';
            $cv->approved_date = date('Y-m-d H:i:s');
            $cv->save();
            tracelog($cv, 'approved');
            Notification::send($cv->creator, new StatusChangedNotification($cv));
        }

        return redirect()->route('deep.petty-cash-vouchers.show', $cipher)->withSuccess('Petty Cash Voucher entry has been approved.');
    }

    public function destroy($id)
    {
        $pettyCashVouchers = PettyCashVoucher::organizationWide()
            ->whereId($id)->delete();
        $this->authorize('delete', $pettyCashVouchers, PettyCashVoucher::class);

        return redirect()->route('deep.petty-cash-vouchers.index')
            ->with('success', 'Petty Cash Voucher entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', PettyCashVoucher::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $entries = PettyCashVoucher::find($bulkids);
        foreach ($entries as $pcv) {
            if ($pcv->pettyCashItems) {
                $pcv->pettyCashItems()->delete();
            }
            $pcv->delete();
            tracelog($pcv, 'deleted');
        }

        return redirect()->route('deep.petty-cash-vouchers.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', PettyCashVoucher::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('deep.petty-cash-vouchers.index'), 'name'=>'Petty Cash Vouchers'],
            ['name'=>'Petty Cash Voucher Archives for ' . $organization->name],
        ];
        $search = $request->get('search', '');

        $pettyCashVouchers = PettyCashVoucher::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.outflows.petty-cash-vouchers.table', compact('pettyCashVouchers'));
        }

        return view('deep.outflows.petty-cash-vouchers.archives', compact('breadcrumbs', 'pettyCashVouchers'));
    }

    public function forceDelete($id)
    {
        $pettyCashVoucher = PettyCashVoucher::organizationWide()
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
        $this->authorize('force-delete', $pettyCashVoucher, PettyCashVoucher::class);

        $pettyCashVoucher->forceDelete();

        return redirect()->route('deep.petty-cash-vouchers.archives')
                ->withSuccess('Petty Cash Voucher entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('force-delete-any', PettyCashVoucher::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $pettyCashVouchers = PettyCashVoucher::withTrashed()->find($bulkids);
        foreach ($pettyCashVouchers as $lq) {
            $lq->forceDelete();
        }

        return redirect()->route('deep.petty-cash-vouchers.archives')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $cv = PettyCashVoucher::organizationWide()->withTrashed()->findOrFail($id);
        $this->authorize('restore', $cv, PettyCashVoucher::class);
        if ($cv->hasExistingRelatedToPaymentRequest()) {
            return redirect()->route('deep.petty-cash-vouchers.archives')
                ->with('warning', 'Cash Voucher entry cannot be restored!');
        }
        $cv->restore();

        return redirect()->route('deep.petty-cash-vouchers.archives')
            ->withSuccess('Petty Cash Voucher entry has been restored successfully!');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', PettyCashVoucher::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $pettyCashVouchers = PettyCashVoucher::withTrashed()->find($bulkids);
        foreach ($pettyCashVouchers as $lq) {
            if ($lq->hasExistingRelatedToPaymentRequest()) {
                return redirect()->route('deep.petty-cash-vouchers.archives')
                    ->with('warning', 'Petty Cash Voucher entry ' . $lq->code . ' cannot be restored!');
            }
            $lq->restore();
        }

        return redirect()->route('deep.petty-cash-vouchers.archives')
            ->withSuccess('Selected entries have been restored!');
    }

    public function submit($cipher)
    {
        $cv = PettyCashVoucher::whereCode(vaultout($cipher))->firstOrFail();
        if ($cv && $cv->creator_id == auser()->id) {
            $cv->status = 'submitted';
            $cv->submitted_date = date('Y-m-d H:i:s');
            $cv->save();
            tracelog($cv, 'submitted');
            Notification::send($cv->creator, new StatusChangedNotification($cv));
        }

        return redirect()->route('deep.petty-cash-vouchers.show', vaultin($cv->code))->withSuccess('Check Voucher Entry has been submitted for printing.');
    }
}
