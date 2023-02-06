<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Models\Activity;
use App\Http\Controllers\Controller;
use  App\Http\Requests\Portal\AckReceiptStoreRequest;
use App\Models\Bank;
use App\Models\Inflows\AcknowledgementReceipt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Str;

class AcknowledgementReceiptController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', AcknowledgementReceipt::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Acknowledgment Receipts for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $banks = Bank::all();
        $receipts = AcknowledgementReceipt::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $request->session()->forget('startdate');
        $request->session()->forget('enddate');

        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $receipts = AcknowledgementReceipt::organizationWide()
                ->search($search)
                ->sortable()
                ->whereBetween('received_date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $request->session()->put('receipts', $receipts);

        if ($request->ajax()) {
            return view('portal.inflows.ack-receipts.table', compact('receipts'));
        }

        return view('portal.inflows.ack-receipts.index', compact('breadcrumbs', 'org', 'receipts', 'banks'));
    }

    public function create()
    {
        $this->authorize('create', AcknowledgementReceipt::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.sales-orders.index'), 'name'=>'Acknowledgment Receipts'],
            ['name'=> 'Create Sales Order Entry for ' . $org->name],
        ];

        $banks = Bank::all();

        // return view('portal.inflows.sales-orders.create', compact('breadcrumbs', 'client', 'customers', 'statuses'));
        return view('portal.inflows.ack-receipts.create', compact('breadcrumbs', 'org', 'banks'));
    }

    public function store(AckReceiptStoreRequest $request)
    {
        $this->authorize('create', AcknowledgementReceipt::class);
        $org = auser()->organization;
        $ack = AcknowledgementReceipt::create([
            'organization_id' => $org->id,
            'received_from' => $request->received_from,
            'amount' => $request->amount,
            'bank_id' => $request->bank_id,
            'branch' => $request->branch,
            'reference' => $request->reference,
            'terms' => $request->terms,
            'purpose' => $request->purpose,
            'receiver' => $request->receiver,
            'receiver_position' => $request->receiver_position,
            'received_date' => $request->received_date ?? date('Y-m-d'),
        ]);

        activity()
            ->performedOn($ack)
            ->useLog('receipt')
            ->causedBy(auser()->id)
            ->log('submitted');

        return redirect()->route('portal.acknowledgement-receipts.show', vaultin($ack->code))->with('success', 'Acknowledgment Receipt saved!');
    }

    public function show(Request $request, $cipher)
    {
        $org = auser()->organization;
        $decipher = vaultout($cipher);
        $receipt = AcknowledgementReceipt::where('code', $decipher)->first();
        $this->authorize('view',$receipt, AcknowledgementReceipt::class);
        if ($receipt && $receipt->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.acknowledgement-receipts.index'), 'name'=>'Acknowledgment Receipts'],
                ['name'=>   'Acknowledgment Receipt Entry details'],
            ];

            $activities = Activity::where('subject_type', AcknowledgementReceipt::class)
                ->where('subject_id', $receipt->id)
                ->get();

            return view('portal.inflows.ack-receipts.show', compact('breadcrumbs', 'org', 'receipt','activities'));
        } else {
            return redirect()->route('portal.acknowledgement-receipts.index')
                ->with('danger', 'Invalid Acknowledgment Receipt entry..');
        }
    }

    public function edit($cipher)
    {
        $org = auser()->organization;
        $receipt = AcknowledgementReceipt::whereCode(vaultout($cipher))->first();
        $this->authorize('update',$receipt, AcknowledgementReceipt::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.acknowledgement-receipts.index'), 'name'=>'Acknowledgment Receipts'],
            ['name'=> 'Edit Receipt Entry for ' . $org->name . ' #' . $receipt->code],
        ];

        $banks = Bank::all();

        return view(
            'portal.inflows.ack-receipts.edit',
            compact('breadcrumbs', 'org', 'receipt', 'banks')
        );
    }

    public function update(AckReceiptStoreRequest $request, $cipher)
    {
        $org = auser()->organization;
        $decipher = vaultout($cipher);

        $ack = AcknowledgementReceipt::organizationWide()
            ->where('code', $decipher)
            ->update([
                'organization_id' => $org->id,
                'received_from' => $request->received_from,
                'amount' => $request->amount,
                'bank_id' => $request->bank_id,
                'branch' => $request->branch,
                'reference' => $request->reference,
                'terms' => $request->terms,
                'purpose' => $request->purpose,
                'receiver' => $request->receiver,
                'receiver_position' => $request->receiver_position,
                'received_date' => $request->received_date ?? date('Y-m-d'),
            ]);
        $receipt = AcknowledgementReceipt::organizationWide()
            ->where('code', $decipher)->first();

        activity()
            ->performedOn($receipt)
            ->useLog('receipt')
            ->causedBy(auser()->id)
            ->log('updated');

        return redirect()->route('portal.acknowledgement-receipts.show', vaultin($receipt->code))->with('success', 'Acknowledgment Receipt saved!');
    }

    public function destroy($id)
    {
        $receipt = AcknowledgementReceipt::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete',$receipt, AcknowledgementReceipt::class);
        // foreach($salesOrder->salesOrderItems() as $so){
        //     $so->delete();
        // }
        $receipt->delete();

        activity()
            ->performedOn($receipt)
            ->useLog('receipt')
            ->causedBy(auser()->id)
            ->log('deleted');

        return redirect()->route('portal.acknowledgement-receipts.index')
                ->with('success', 'Receipt entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', AcknowledgementReceipt::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $receipts = AcknowledgementReceipt::find($bulkids);
        foreach ($receipts as $ack) {
            //$so->salesOrderItems()->delete();
            $ack->delete();
            activity()
                ->performedOn($ack)
                ->useLog('receipt')
                ->causedBy(auser()->id)
                ->log('deleted');
        }

        return redirect()->route('portal.acknowledgement-receipts.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'attachment' => 'required|file',
        ]);

        $receipt = AcknowledgementReceipt::whereCode(vaultout($cipher))->firstOrFail();
        if ($receipt) {
            $receipt->uploaded_date = date('Y-m-d H:i:s');

            $uuid = Str::uuid();
            $receipt->uuid = $uuid;
            if (request()->hasFile('attachment')) {
                $file = request()->file('attachment');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('receipts/' . $receipt->organization->code, $path, 's3');
                $receipt->attachment = $path;
            }
            $receipt->save();

            activity()
                ->performedOn($receipt)
                ->useLog('receipt')
                ->causedBy(auser()->id)
                ->log('uploaded');

            // notify approver here
            // $recipient = User::find($request->approver);
            // $details = [
            //     'full_name' => $recipient->full_name,
            //     'code' => $inv->code,
            // ];
            // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
            // Notification::send(auser(), new CashAdvanceSubmittedNotification($inv));
            // Notification::send($recipient, new CashAdvanceForApprovalNotification($inv));
        }

        return redirect()->route('portal.acknowledgement-receipts.show', $cipher)->withSuccess('Receipt offline file has been uploaded.');
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.acknowledgement-receipts.index'), 'name'=>'Acknowledgement Receipts'],
            ['name'=>'Acknowledgement Receipt Archives for ' . $org->name],
        ];
        $search = $request->get('search', '');

        $receipts = AcknowledgementReceipt::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.inflows.ack-receipts.table', compact('receipts'));
        }

        return view('portal.inflows.ack-receipts.archives', compact('breadcrumbs', 'receipts'));
    }

    public function forceDelete($id)
    {
        $receipt = AcknowledgementReceipt::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('delete',$receipt, AcknowledgementReceipt::class);

        $receipt->forceDelete();

        return redirect()->route('portal.acknowledgement-receipts.archives')
                ->with('success', 'Acknowledgement Receipt entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('delete-any', AcknowledgementReceipt::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $receipts = AcknowledgementReceipt::withTrashed()->find($bulkids);
        foreach ($receipts as $re) {
            $re->forceDelete();
        }

        return redirect()->route('portal.acknowledgement-receipts.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $ack = AcknowledgementReceipt::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore',$ack, AcknowledgementReceipt::class);
        $ack->restore();

        activity()
            ->performedOn($ack)
            ->useLog('receipt')
            ->causedBy(auser()->id)
            ->log('restored');
        
        session()->flash('success', 'Acknowledgement Receipt entry has been restored successfully!');

        return redirect()->route('portal.acknowledgement-receipts.archives');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', AcknowledgementReceipt::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $receipts = AcknowledgementReceipt::withTrashed()->find($bulkids);
        foreach ($receipts as $re) {
            $re->restore();
            activity()
                ->performedOn($re)
                ->useLog('receipt')
                ->causedBy(auser()->id)
                ->log('restored');
        }

        return redirect()->route('portal.acknowledgement-receipts.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
