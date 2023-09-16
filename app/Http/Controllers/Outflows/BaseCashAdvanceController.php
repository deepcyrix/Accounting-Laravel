<?php

namespace App\Http\Controllers\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CaQuickStoreRequest;
use App\Http\Requests\Portal\CashAdvanceStoreRequest;
use App\Http\Requests\Portal\CashAdvanceUpdateRequest;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentRequest;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Storage;

class BaseCashAdvanceController extends Controller
{
    protected $moduleClass;
    protected $subModuleClass;
    protected $moduleRequestClass;
    protected $kbModulePlural;
    protected $ucModulePlural;
    protected $ucModuleSingle;

    public function index(Request $request)
    {
        $this->authorize('view-any', CashAdvance::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => "/", 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => 'Cash Advances for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $cashAdvances = CashAdvance::organizationWide()
            ->sortable()
            ->search($search)
            ->latest();

        $cashAdvances = setSessionDateRangePaginate($request, 'cashAdvances', $cashAdvances, 'request_date');

        if ($request->ajax()) {
            return view('portal.outflows.cash-advances.table', compact('cashAdvances'));
        }

        return view('portal.outflows.cash-advances.index', compact('breadcrumbs', 'cashAdvances', 'search'));
    }

    public function create()
    {
        $this->authorize('create', CashAdvance::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> "/", 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name' => $this->ucModulePlural],
            ['name' => 'Create Cash Advance Entry for ' . $organization->name],
        ];
        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'cash-advances')->get()->sortBy('level');

        return view(userSide() . '.outflows.cash-advances.create', compact('breadcrumbs', 'organization', 'signatories'));
    }

    public function quickCreate()
    {
        $this->authorize('create', CashAdvance::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> "/", 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name' => $this->ucModulePlural],
            ['name' => 'Create Cash Advance Entry for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'cash-advances')->get()->sortBy('level');

        return view('portal.outflows.cash-advances.quick-create', compact('breadcrumbs', 'organization', 'signatories'));
    }

    public function quickStore(CaQuickStoreRequest $request)
    {
        $this->authorize('create', CashAdvance::class);
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $ca = new CashAdvance();
            $ca->organization_id = $organization->id;
            $ca->creator_id = auser()->id;
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->save();
            createSignatories($ca, $request);

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'drafted without breakdown');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'saved for printing without breakdown');
            }
            DB::commit();
            $status_msg = [
                'draft' => 'Cash Advance entry saved as draft!',
                'submitted' => 'Cash Advance entry saved for printing!',
            ];

            return redirect()->route('portal.cash-advances.show', vaultin($ca->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.cash-advances.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function store(CashAdvanceStoreRequest $request)
    {
        $this->authorize('create', CashAdvance::class);
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $ca = new CashAdvance();
            $ca->organization_id = $organization->id;
            $ca->creator_id = auser()->id;
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->save();
            createSignatories($ca, $request);

            $count = count($request->lq_item_group);
            for ($i = 0; $i < $count; $i++) {
                $lq = new Liquidation();
                $lq->organization_id = $organization->id;
                $lq->cash_advance_id = $ca->id;
                $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                $lq->save();
            }

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'drafted');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'saved for printing');
            }
            DB::commit();
            $status_msg = [
                'draft' => 'Cash Advance entry saved as draft!',
                'submitted' => 'Cash Advance entry saved for printing!',
            ];

            return redirect()->route('portal.cash-advances.show', vaultin($ca->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.cash-advances.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $ca = CashAdvance::organizationWide()->where('code', vaultout($cipher))->first();
        $this->authorize('view', $ca, CashAdvance::class);

        if ($ca && $ca->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> "/", 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link'=> route('portal.cash-advances.index'), 'name' => $this->ucModulePlural],
                ['name'=>   'Cash Advance Entry details'],
            ];

            $steps = [
                ['status' => 'draft', 'date' => humanify($ca->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($ca->submitted_date), 'display' => 'For Printing'],
                ['status' => 'uploaded', 'date' => humanify($ca->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                ['status' => 'liquidated', 'date' => humanify($ca->liquidated_date), 'display' => 'With Liquidations'],
                ['status' => 'approved', 'date' => humanify($ca->approved_date), 'display' => 'Closed'],
            ];

            if ($ca->signatories->count() > 0) {
                $signatories = $ca->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->where('document_type', 'cash-advances')->get()->sortBy('level');
            }
            $paymentRequests = PaymentRequest::organizationWide()->get();
            $activities = Activity::where('subject_type', CashAdvance::class)->where('subject_id', $ca->id)->get();

            return view(userSide() . '.outflows.cash-advances.show', compact(
                'breadcrumbs',
                'activities',
                'signatories',
                'organization',
                'ca',
                'paymentRequests',
                'steps',
                'cipher'
            ));
        } else {
            return redirect()->route('portal.cash-advances.index')
                ->withDanger('Invalid cash advance entry..');
        }
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> "/", 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name' => $this->ucModulePlural],
            ['name' => 'Edit Cash Advance Entry for ' . $organization->name],
        ];

        $cashAdvance = CashAdvance::organizationWide()
            ->whereCode(vaultout($cipher))
            ->lockForUpdate()->first();
        $this->authorize('update', $cashAdvance, CashAdvance::class);
        if ($cashAdvance && $cashAdvance->status == 'draft' && $cashAdvance->organization_id == auser()->active_organization_id) {
            return view('portal.outflows.cash-advances.edit', compact('breadcrumbs', 'organization', 'cashAdvance', 'cipher'));
        } else {
            return redirect()->back()
                ->withDanger('Invalid action..');
        }
    }

    public function update(CashAdvanceUpdateRequest $request, $cipher)
    {
        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $ca = CashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
            $this->authorize('update', $ca, CashAdvance::class);
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->approved_by = $request->approved_by;
            $ca->released_by = $request->released_by;
            $ca->validated_by = $request->validated_by;
            $ca->liquidated_by = $request->liquidated_by;
            $ca->save();

            Liquidation::where('cash_advance_id', $ca->id)->delete();
            if ($request->lq_item_group) {
                $count = count($request->lq_item_group);
                for ($i = 0; $i < $count; $i++) {
                    $lq = new Liquidation();
                    $lq->organization_id = $organization->id;
                    $lq->cash_advance_id = $ca->id;
                    $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                    $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                    $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                    $lq->save();
                }
            }

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'drafted');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                tracelog($ca, 'submitted');
            }
            DB::commit();

            $status_msg = [
                'draft' => 'Cash Advance entry saved as draft!',
                'submitted' => 'Cash Advance entry submitted for approval!',
            ];

            return redirect()->route('portal.cash-advances.show', $cipher)
                ->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.cash-advances.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function submit($cipher)
    {
        $ca = CashAdvance::whereCode(vaultout($cipher))->firstOrFail();
        if ($ca && $ca->creator_id == auser()->id) {
            $ca->status = 'submitted';
            $ca->submitted_date = date('Y-m-d H:i:s');
            $ca->save();
            tracelog($ca, 'submitted');
            Notification::send($ca->creator, new StatusChangedNotification($ca));
        }

        return redirect()->route('portal.cash-advances.show', vaultin($ca->code))->withSuccess('Cash Advance Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        DB::beginTransaction();
        try {
            $ca = CashAdvance::whereCode(vaultout($cipher))->firstOrFail();
            if ($ca && $ca->creator_id == auser()->id) {
                $ca->status = 'uploaded';
                $ca->uploaded_date = date('Y-m-d H:i:s');

                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $caff = $ca->attachments()->whereType('ff')->first();
                    if ($caff && Storage::disk('attachments')->exists($caff->attachment)) {
                        Storage::disk('attachments')->delete($caff->attachment);
                    }
                    $file = request()->file('entity_upload_file');
                    $filename = $ca->organization->code . '/cash-advances/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);
                    $ca->attachments()->save($media);
                }
                $ca->save();
                DB::commit();
                tracelog($ca, 'uploaded');
                Notification::send($ca->creator, new StatusChangedNotification($ca));
            }

            return redirect()->route('portal.cash-advances.show', $cipher)->withSuccess('Cash Advance form file has been uploaded.');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.cash-advances.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function liquidize($cipher)
    {
        $organization = auser()->organization;
        $cashAdvance = CashAdvance::whereCode(vaultout($cipher))->firstOrFail();

        if ($cashAdvance && $cashAdvance->organization_id == auser()->active_organization_id) {
            if ($cashAdvance->status != 'uploaded') {
                return redirect()->route('portal.cash-advances.index')
                    ->with('danger', 'Invalid cash advance access..');
            }
            $breadcrumbs = [
                ['link' => "/", 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route('portal.cash-advances.index'), 'name' => $this->ucModulePlural],
                ['link' => route('portal.cash-advances.show', $cipher), 'name' => 'Cash Advance Details'],
                ['name' => 'Attach Liquidation Form for ' . $cashAdvance->code],
            ];

            $activities = Activity::where('subject_type', CashAdvance::class)->where('subject_id', $cashAdvance->id)->get();

            return view('portal.outflows.cash-advances.liquidize', compact(
                'breadcrumbs',
                'activities',
                'organization',
                'cashAdvance'
            ));
        } else {
            return redirect()->route('portal.cash-advances.index')
                ->with('danger', 'Invalid cash advance entry..');
        }
    }

    public function approve($cipher)
    {
        $ca = CashAdvance::whereCode(vaultout($cipher))->firstOrFail();
        if ($ca && $ca->creator_id == auser()->id) {
            $ca->status = 'approved';
            $ca->approved_date = date('Y-m-d H:i:s');
            $ca->save();
            tracelog($ca, 'locked and closed for modification');
            Notification::send($ca->creator, new StatusChangedNotification($ca));
        }

        return redirect()->route('portal.cash-advances.show', $cipher)
            ->withSuccess('Cash Advance Entry has been locked and closed for modification.');
    }

    public function destroy($id)
    {
        $cashAdvance = CashAdvance::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete', $cashAdvance, CashAdvance::class);

        foreach ($cashAdvance->liquidations() as $lq) {
            $lq->delete();
            tracelog($ca, 'deleted');
        }
        $cashAdvance->delete();

        return redirect()->route('portal.cash-advances.index')
                ->withSuccess('Cash Advance entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', CashAdvance::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $cashAdvances = CashAdvance::find($bulkids);
        foreach ($cashAdvances as $ca) {
            if ($ca->liquidations) {
                $ca->liquidations()->delete();
            }
            $ca->delete();
            tracelog($ca, 'deleted');
        }

        return redirect()->route('portal.cash-advances.index')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function retrieve($uuid)
    {
        $ca = CashAdvance::whereUuid($uuid)->firstOrFail();
        if ($ca->attachment != null) {
            $pathToFile = storage_path('app/' . $ca->attachment);

            return response()->file($pathToFile, [
                'Content-Type' => 'application/pdf',
            ]);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', CashAdvance::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>"/", 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name' => $this->ucModulePlural],
            ['name' => 'Cash Advance Archives for ' . $organization->name],
        ];
        $search = $request->get('search', '');

        $cashAdvances = CashAdvance::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.cash-advances.table', compact('cashAdvances'));
        }

        return view('portal.outflows.cash-advances.archives', compact('breadcrumbs', 'cashAdvances'));
    }

    public function forceDelete($id)
    {
        $cashAdvance = CashAdvance::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $cashAdvance, CashAdvance::class);
        foreach ($cashAdvance->liquidations() as $lq) {
            $lq->withTrashed()->forceDelete();
        }
        $cashAdvance->forceDelete();

        return redirect()->route('portal.cash-advances.archives')
                ->withSuccess('Project Cash Advance entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('force-delete-any', CashAdvance::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $cashAdvances = CashAdvance::withTrashed()->find($bulkids);
        foreach ($cashAdvances as $lq) {
            $lq->liquidations()->forceDelete();
            $lq->forceDelete();
        }

        return redirect()->route('portal.cash-advances.archives')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $cv = CashAdvance::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $cv, CashAdvance::class);
        if ($cv->hasExistingRelatedToPaymentRequest()) {
            return redirect()->route('portal.cash-advances.archives')
                ->with('warning', 'Cash Advance entry cannot be restored!');
        }
        $cv->restore();

        return redirect()->route('portal.cash-advances.archives')
            ->withSuccess('Project Cash Advance entry has been restored successfully!');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', CashAdvance::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $cashAdvances = CashAdvance::withTrashed()->find($bulkids);
        foreach ($cashAdvances as $lq) {
            if ($lq->hasExistingRelatedToPaymentRequest()) {
                return redirect()->route('portal.cash-advances.archives')
                    ->with('warning', 'Cash Advance Voucher entry ' . $lq->code . ' cannot be restored!');
            }
            $lq->liquidations()->restore();
            $lq->restore();
        }

        return redirect()->route('portal.cash-advances.archives')
            ->withSuccess('Selected entries have been restored!');
    }
}
