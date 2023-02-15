<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CaQuickStoreRequest;
use App\Http\Requests\Portal\CashAdvanceStoreRequest;
use App\Http\Requests\Portal\CashAdvanceUpdateRequest;
use App\Models\Activity;
use App\Models\MediaFile;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Storage;
use Str;

class CashAdvanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', CashAdvance::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['name' => 'Cash Advance for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $cashAdvances = CashAdvance::organizationWide()
            ->sortable()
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
            $cashAdvances = CashAdvance::organizationWide()
                ->search($search)
                ->sortable()
                ->whereBetween('request_date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $request->session()->put('cashAdvances', $cashAdvances);
        if ($request->ajax()) {
            return view('portal.outflows.cash-advances.table', compact('cashAdvances'));
        }

        return view('portal.outflows.cash-advances.index', compact('breadcrumbs', 'cashAdvances', 'search'));
    }

    public function create()
    {
        $this->authorize('create', CashAdvance::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name'=>'Cash Advances'],
            ['name'=> 'Create Cash Advance Entry for ' . $org->name],
        ];

        return view('portal.outflows.cash-advances.create', compact('breadcrumbs', 'org'));
    }

    public function quickCreate()
    {
        $this->authorize('create', CashAdvance::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name'=>'Cash Advances'],
            ['name'=> 'Create Cash Advance Entry for ' . $org->name],
        ];

        return view('portal.outflows.cash-advances.quick-create', compact('breadcrumbs', 'org'));
    }

    public function quickStore(CaQuickStoreRequest $request)
    {
        $this->authorize('create', CashAdvance::class);
        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $ca = new CashAdvance();
            $ca->organization_id = $org->id;
            $ca->creator_id = auser()->id;
            $ca->request_date = $request->request_date;
            $ca->requestor = $request->requestor;
            $ca->status = $request->status;
            $ca->budget_amt = $request->budget_amt;
            $ca->purpose = $request->purpose;
            $ca->save();

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->log('drafted without breakdown');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->log('saved for printing without breakdown');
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
            $org = auser()->organization;
            $ca = new CashAdvance();
            $ca->organization_id = $org->id;
            $ca->creator_id = auser()->id;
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

            $count = count($request->lq_item_group);
            for ($i = 0; $i < $count; $i++) {
                $lq = new Liquidation();
                $lq->organization_id = $org->id;
                $lq->cash_advance_id = $ca->id;
                $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                $lq->save();
            }

            if ($ca->status == 'draft') {
                $ca->drafted_date = date('Y-m-d H:i:s');
                $ca->save();
                activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->log('drafted');
            } else {
                // $recipient = User::find($request->approver_id);
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();
                activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->log('saved for printing');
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

        if ($ca && $ca->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.cash-advances.index'), 'name'=>'Cash Advance'],
                ['name'=>   'Cash Advance Entry details'],
            ];

            $steps = [
                ['status' => 'draft', 'date' => humanify($ca->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($ca->submitted_date), 'display' => 'For Printing'],
                ['status' => 'uploaded', 'date' => humanify($ca->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                ['status' => 'liquidated', 'date' => humanify($ca->liquidated_date), 'display' => 'With Liquidations'],
                ['status' => 'approved', 'date' => humanify($ca->approved_date), 'display' => 'Closed'],
            ];

            $paymentRequests = PaymentRequest::organizationWide()->get();
            $activities = Activity::where('subject_type', CashAdvance::class)->where('subject_id', $ca->id)->get();

            return view('portal.outflows.cash-advances.show', compact(
                'breadcrumbs',
                'activities',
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
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name'=>'Cash Advance'],
            ['name'=> 'Edit Cash Advance Entry for ' . $organization->name],
        ];

        $cashAdvance = CashAdvance::organizationWide()->whereCode(vaultout($cipher))->first();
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

                activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->log('drafted');
            } else {
                $ca->submitted_date = date('Y-m-d H:i:s');
                $ca->save();

                activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->log('submitted');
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

            activity()
                ->performedOn($ca)
                ->useLog('ca')
                ->causedBy(auser()->id)
                ->log('submitted');
        }

        return redirect()->route('portal.cash-advances.show', vaultin($ca->code))->withSuccess('Cash Advance Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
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
                    ]);
                    $ca->attachments()->save($media);
                }
                $ca->save();
                DB::commit();

                activity()
                    ->performedOn($ca)
                    ->useLog('ca')
                    ->causedBy(auser()->id)
                    ->log('uploaded');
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
                ['link' => '/', 'name'=>'Home'],
                ['name' => 'Documents'],
                ['link' => route('portal.cash-advances.index'), 'name'=>'Cash Advances'],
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

            activity()
                ->performedOn($ca)
                ->useLog('ca')
                ->causedBy(auser()->id)
                ->log('locked and closed for modification');
        }

        return redirect()->route('portal.cash-advances.show', $cipher)
            ->withSuccess('Cash Advance Entry has been locked and closed for modification.');
    }

    public function destroy($id)
    {
        $cashAdvance = CashAdvance::organizationWide()
            ->where('id', $id)->first();

        foreach ($cashAdvance->liquidations() as $lq) {
            $lq->delete();
        }
        $cashAdvance->delete();

        return redirect()->route('portal.cash-advances.index')
                ->withSuccess('Cash Advance entry deleted!');
    }

    public function batchDelete(Request $request)
    {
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

            activity()
                ->performedOn($ca)
                ->useLog('ca')
                ->causedBy(auser()->id)
                ->log('deleted');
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
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.cash-advances.index'), 'name'=>'Cash Advances'],
            ['name'=>'Cash Advance Archives for ' . $org->name],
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
        foreach ($cashAdvance->liquidations() as $lq) {
            $lq->withTrashed()->forceDelete();
        }
        $cashAdvance->forceDelete();

        return redirect()->route('portal.cash-advances.archives')
                ->withSuccess('Project Cash Advance entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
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
        CashAdvance::organizationWide()->withTrashed()->find($id)->restore();

        return redirect()->route('portal.cash-advances.archives')
            ->withSuccess('Project Cash Advance entry has been restored successfully!');
    }

    public function batchRestore(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $cashAdvances = CashAdvance::withTrashed()->find($bulkids);
        foreach ($cashAdvances as $lq) {
            $lq->liquidations()->restore();
            $lq->restore();
        }

        return redirect()->route('portal.cash-advances.archives')
            ->withSuccess('Selected entries have been restored!');
    }
}
