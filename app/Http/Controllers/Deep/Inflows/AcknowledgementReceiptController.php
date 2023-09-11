<?php

namespace App\Http\Controllers\Deep\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\AckReceiptStoreRequest;
use  App\Models\Activity;
use App\Models\Bank;
use App\Models\DefaultSignatory;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Str;

class AcknowledgementReceiptController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', AcknowledgementReceipt::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Acknowledgement Receipts for ' . $organization->name],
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

        return view('deep.inflows.acknowledgement-receipts.index', compact('breadcrumbs', 'organization', 'receipts', 'banks'));
    }

    public function create()
    {
        $this->authorize('create', AcknowledgementReceipt::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.acknowledgement-receipts.index'), 'name'=>'Acknowledgement Receipts'],
            ['name'=> 'Create Acknowledgement Receipt Entry for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'acknowledgement-receipts')->get()->sortBy('level');
        $banks = Bank::all();

        return view('deep.inflows.acknowledgement-receipts.create', compact('breadcrumbs', 'organization', 'banks', 'signatories'));
    }

    public function store(AckReceiptStoreRequest $request)
    {
        $this->authorize('create', AcknowledgementReceipt::class);
        $organization = auser()->organization;
        $ack = AcknowledgementReceipt::create([
            'organization_id' => $organization->id,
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
            'creator_id' => auser()->id,
        ]);
        createSignatories($ack, $request);

        return redirect()->route('deep.acknowledgement-receipts.show', vaultin($ack->code))->with('success', 'Acknowledgement Receipt saved!');
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = vaultout($cipher);
        $receipt = AcknowledgementReceipt::where('code', $decipher)->first();
        $this->authorize('view', $receipt, AcknowledgementReceipt::class);
        if ($receipt && $receipt->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('deep.acknowledgement-receipts.index'), 'name'=>'Acknowledgement Receipts'],
                ['name'=>   'Acknowledgement Receipt Entry details'],
            ];

            if ($receipt->signatories->count() > 0) {
                $signatories = $receipt->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'acknowledgement-receipts')->get()->sortBy('level');
            }
            $activities = Activity::where('subject_type', AcknowledgementReceipt::class)
                ->where('subject_id', $receipt->id)
                ->get();

            return view('deep.inflows.acknowledgement-receipts.show', compact('breadcrumbs', 'organization', 'receipt', 'activities', 'signatories'));
        } else {
            return redirect()->route('deep.acknowledgement-receipts.index')
                ->with('danger', 'Invalid Acknowledgement Receipt entry..');
        }
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $receipt = AcknowledgementReceipt::whereCode(vaultout($cipher))->first();
        $this->authorize('update', $receipt, AcknowledgementReceipt::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.acknowledgement-receipts.index'), 'name'=>'Acknowledgement Receipts'],
            ['name'=> 'Edit Receipt Entry for ' . $organization->name . ' #' . $receipt->code],
        ];

        $banks = Bank::all();

        return view(
            'deep.inflows.acknowledgement-receipts.edit',
            compact('breadcrumbs', 'organization', 'receipt', 'banks')
        );
    }

    public function update(AckReceiptStoreRequest $request, $cipher)
    {
        $decipher = vaultout($cipher);
        $receipt = AcknowledgementReceipt::where('code', $decipher)->first();
        $this->authorize('update', $receipt, AcknowledgementReceipt::class);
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

        tracelog($receipt, 'updated');

        return redirect()->route('deep.acknowledgement-receipts.show', $cipher)->with('success', 'Acknowledgement Receipt updated!');
    }

    public function destroy($id)
    {
        $receipt = AcknowledgementReceipt::find($id);
        $this->authorize('delete', $receipt, AcknowledgementReceipt::class);
        $receipt->delete();

        tracelog($receipt, 'deleted');

        return redirect()->route('deep.acknowledgement-receipts.index')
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
            $ack->delete();
            tracelog($ack, 'deleted');
        }

        return redirect()->route('deep.acknowledgement-receipts.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        $receipt = AcknowledgementReceipt::whereCode(vaultout($cipher))->firstOrFail();
        if ($receipt) {
            $receipt->uploaded_date = date('Y-m-d H:i:s');

            $uuid = Str::uuid();
            $receipt->uuid = $uuid;
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('receipts/' . $receipt->organization->code, $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                    'creator_id' => auser()->id,
                ]);
                $receipt->attachments()->save($media);
                $receipt->attachment = $path;
            }
            $receipt->saveQuietly();
            $receipt->uploaded();
        }

        return redirect()->route('deep.acknowledgement-receipts.show', $cipher)->withSuccess('Receipt offline file has been uploaded.');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', AcknowledgementReceipt::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('deep.acknowledgement-receipts.index'), 'name'=>'Acknowledgement Receipts'],
            ['name'=>'Acknowledgement Receipt Archives for ' . $organization->name],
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
        $this->authorize('delete', $receipt, AcknowledgementReceipt::class);

        $receipt->forceDelete();

        return redirect()->route('deep.acknowledgement-receipts.archives')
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

        return redirect()->route('deep.acknowledgement-receipts.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $ack = AcknowledgementReceipt::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $ack, AcknowledgementReceipt::class);
        $ack->restore();

        session()->flash('success', 'Acknowledgement Receipt entry has been restored successfully!');

        return redirect()->route('deep.acknowledgement-receipts.archives');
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
        }

        return redirect()->route('deep.acknowledgement-receipts.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
