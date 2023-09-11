<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\AckReceiptStoreRequest;
use App\Models\Activity;
use App\Models\Bank;
use App\Models\DefaultSignatory;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Str;

class AcknowledgementReceiptController extends Controller
{
    private $moduleClass = AcknowledgementReceipt::class;
    private $kbModulePlural = 'acknowledgement-receipts'; //kebab-case
    private $ucModulePlural; //upper-case words plural form
    private $ucModuleSingle; //upper-case words singular form

    public function __construct() {
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isRoute = true)
    {
        $userSide = userSide();
        $moduleGroup = $isRoute ? $this->kbModulePlural : "inflows.$this->kbModulePlural";
        return "$userSide.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=> $this->ucModulePlural . ' for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $banks = Bank::all();
        $receipts = AcknowledgementReceipt::organizationWide()
            ->search($search)
            ->sortable()
            ->latest();

        $receipts = setSessionDateRangePaginate($request, 'receipts', $receipts, 'received_date');
        if ($request->ajax()) {
            return view($this->getReturnPath('table', 0), compact('receipts'));
        }

        return view($this->getReturnPath('index', 0),
            compact('breadcrumbs', 'organization', 'receipts', 'banks'));
    }

    public function create()
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => "Home"],
            ['name' => "Documents"],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $this->ucModuleSingle Entry for " . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
            ->typeWide($this->kbModulePlural)
            ->get()->sortBy('level');
        $banks = Bank::all();

        return view($this->getReturnPath('create', 0),
            compact('breadcrumbs', 'organization', 'banks', 'signatories'));
    }

    public function store(AckReceiptStoreRequest $request)
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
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

        return redirect()
            ->route($this->getReturnPath('show'), vaultin($ack->code))
            ->with('success', "$this->ucModuleSingle saved!");
    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $decipher = vaultout($cipher);
        $receipt = AcknowledgementReceipt::where('code', $decipher)->first();
        $this->authorize('view', $receipt, $this->moduleClass);
        if ($receipt && $receipt->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link' => "/", 'name' => "Home"],
                ['name' => "Documents"],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['name' => "$this->ucModuleSingle Entry details"],
            ];

            if ($receipt->signatories->count() > 0) {
                $signatories = $receipt->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                ->typeWide($this->kbModulePlural)
                ->get()->sortBy('level');
            }
            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $receipt->id)
                ->get();

            return view($this->getReturnPath('show', 0),
                compact('breadcrumbs', 'organization', 'receipt', 'activities', 'signatories'));
        } else {
            return redirect()->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function edit($cipher)
    {
        $organization = $this->getOrganization();
        $receipt = AcknowledgementReceipt::whereCode(vaultout($cipher))
            ->lockForUpdate()->first();
        $this->authorize('update', $receipt, $this->moduleClass);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name'=> "Edit $this->ucModuleSingle Entry for $organization->name #$receipt->code"],
        ];

        $banks = Bank::all();

        return view($this->getReturnPath('edit', 0),
            compact('breadcrumbs', 'organization', 'receipt', 'banks')
        );
    }

    public function update(AckReceiptStoreRequest $request, $cipher)
    {
        $decipher = vaultout($cipher);
        $receipt = AcknowledgementReceipt::where('code', $decipher)->first();
        $this->authorize('update', $receipt, $this->moduleClass);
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

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle updated!");
    }

    public function destroy($id)
    {
        $receipt = AcknowledgementReceipt::find($id);
        $this->authorize('delete', $receipt, $this->moduleClass);
        $receipt->delete();
        tracelog($receipt, 'deleted');

        return redirect()->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        dd($request->bulkids);

        $bulkids = explode(',', $request->bulkids);
        $receipts = AcknowledgementReceipt::find($bulkids);
        foreach ($receipts as $ack) {
            $ack->delete();
            tracelog($ack, 'deleted');
        }

        return redirect()->route($this->getReturnPath('index'))
            ->withSuccess("Selected entries have been deleted!");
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

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle offline file has been uploaded.");
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link'=>'/', 'name' => "Home"],
            ['name'=> "Documents"],
            ['link'=> route($this->getReturnPath('index')), 'name'=> $this->ucModulePlural],
            ['name'=> "$this->ucModulePlural Archives for $organization->name"],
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
            return view($this->getReturnPath('table', 0), compact('receipts'));
        }

        return view($this->getReturnPath('archives', 0),
            compact('breadcrumbs', 'receipts'));
    }

    public function forceDelete($id)
    {
        $receipt = AcknowledgementReceipt::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('delete', $receipt, $this->moduleClass);

        $receipt->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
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

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("Selected entries have been deleted!");
    }

    public function restore($id)
    {
        $ack = AcknowledgementReceipt::organizationWide()
            ->withTrashed()->find($id);
        $this->authorize('restore', $ack, $this->moduleClass);
        $ack->restore();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', $this->moduleClass);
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

        return redirect()->route($this->getReturnPath('archives'))
            ->withSuccess("Selected entries have been restored!");
    }
}
