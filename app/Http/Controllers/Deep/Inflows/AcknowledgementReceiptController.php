<?php

namespace App\Http\Controllers\Deep\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\AckReceiptStoreRequest;
use  App\Models\Activity;
use App\Models\Bank;
use App\Models\Inflows\AcknowledgementReceipt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Str;

class AcknowledgementReceiptController extends Controller
{
    public function index(Request $request)
    {
        //$this->authorize('view-any', AcknowledgementReceipt::class);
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
            ->latest();
        
        $receipts = setSessionDateRangePaginate($request, 'receipts', $receipts, 'received_date');

        if ($request->ajax()) {
            return view('deep.inflows.acknowledgement-receipts.table', compact('receipts'));
        }

        return view('deep.inflows.acknowledgement-receipts.index', compact('breadcrumbs', 'org', 'receipts', 'banks'));
    }

    public function create()
    {
        //$this->authorize('create', AcknowledgementReceipt::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.acknowledgement-receipts.index'), 'name'=>'Acknowledgment Receipts'],
            ['name'=> 'Create Acknowledgment Receipt Entry for ' . $org->name],
        ];

        $banks = Bank::all();

        // return view('deep.inflows.acknowledgement-receipts.create', compact('breadcrumbs', 'client', 'customers', 'statuses'));
        return view('deep.inflows.acknowledgement-receipts.create', compact('breadcrumbs', 'org', 'banks'));
    }

    public function store(AckReceiptStoreRequest $request)
    {
        //$this->authorize('create', AcknowledgementReceipt::class);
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

        return redirect()->route('deep.acknowledgement-receipts.show', vaultin($ack->code))->with('success', 'Acknowledgment Receipt saved!');
    }

    public function show(Request $request, $cipher)
    {
        $org = auser()->organization;
        $decipher = vaultout($cipher);
        $receipt = AcknowledgementReceipt::where('code', $decipher)->first();
        //$this->authorize('view',$receipt, AcknowledgementReceipt::class);
        if ($receipt && $receipt->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('deep.acknowledgement-receipts.index'), 'name'=>'Acknowledgment Receipts'],
                ['name'=>   'Acknowledgment Receipt Entry details'],
            ];

            $activities = Activity::where('subject_type', AcknowledgementReceipt::class)
                ->where('subject_id', $receipt->id)
                ->get();

            return view('deep.inflows.acknowledgement-receipts.show', compact('breadcrumbs', 'org', 'receipt', 'activities'));
        } else {
            return redirect()->route('deep.acknowledgement-receipts.index')
                ->with('danger', 'Invalid Acknowledgment Receipt entry..');
        }
    }

    public function edit($cipher)
    {
        $org = auser()->organization;
        $receipt = AcknowledgementReceipt::whereCode(vaultout($cipher))->first();
        //$this->authorize('update',$receipt, AcknowledgementReceipt::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.acknowledgement-receipts.index'), 'name'=>'Acknowledgment Receipts'],
            ['name'=> 'Edit Receipt Entry for ' . $org->name . ' #' . $receipt->code],
        ];

        $banks = Bank::all();

        return view(
            'deep.inflows.acknowledgement-receipts.edit',
            compact('breadcrumbs', 'org', 'receipt', 'banks')
        );
    }

    public function update(AckReceiptStoreRequest $request, $cipher)
    {
        $decipher = vaultout($cipher);
        $ack = AcknowledgementReceipt::organizationWide()
            ->where('code', $decipher)
            ->update([
                'organization_id' => auser()->active_organization_id,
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

        // dd($receipt);

        // activity()
        //     ->performedOn($receipt)
        //     ->useLog('receipt')
        //     ->causedBy(auser()->id)
        //     ->log('updated');

        return redirect()->route('deep.acknowledgement-receipts.show', $cipher)->with('success', 'Acknowledgment Receipt updated!');
    }

    public function destroy($id)
    {
        $receipt = AcknowledgementReceipt::organizationWide()
            ->where('id', $id)->first();
        //$this->authorize('delete',$receipt, AcknowledgementReceipt::class);
        // foreach($salesOrder->salesOrderItems() as $so){
        //     $so->delete();
        // }
        $receipt->delete();

        return redirect()->route('deep.acknowledgement-receipts.index')
                ->with('success', 'Receipt entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        //$this->authorize('delete-any', AcknowledgementReceipt::class);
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
        }

        return redirect()->route('deep.acknowledgement-receipts.index')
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
            $receipt->saveQuietly();
            $receipt->uploaded();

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

        return redirect()->route('deep.acknowledgement-receipts.show', $cipher)->withSuccess('Receipt offline file has been uploaded.');
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('deep.acknowledgement-receipts.index'), 'name'=>'Acknowledgement Receipts'],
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
            return view('deep.inflows.acknowledgement-receipts.table', compact('receipts'));
        }

        return view('deep.inflows.acknowledgement-receipts.archives', compact('breadcrumbs', 'receipts'));
    }

    public function forceDelete($id)
    {
        $receipt = AcknowledgementReceipt::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        //$this->authorize('delete',$receipt, AcknowledgementReceipt::class);

        $receipt->forceDelete();

        return redirect()->route('deep.acknowledgement-receipts.archives')
                ->with('success', 'Acknowledgement Receipt entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        //$this->authorize('delete-any', AcknowledgementReceipt::class);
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

        return redirect()->route('deep.acknowledgement-receipts.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $ack = AcknowledgementReceipt::organizationWide()->withTrashed()->find($id);
        //$this->authorize('restore',$ack, AcknowledgementReceipt::class);
        $ack->restore();

        session()->flash('success', 'Acknowledgement Receipt entry has been restored successfully!');

        return redirect()->route('deep.acknowledgement-receipts.archives');
    }

    public function batchRestore(Request $request)
    {
        //$this->authorize('restore-any', AcknowledgementReceipt::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $receipts = AcknowledgementReceipt::withTrashed()->find($bulkids);
        foreach ($receipts as $re) {
            $re->restore();
        }

        return redirect()->route('deep.acknowledgement-receipts.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
