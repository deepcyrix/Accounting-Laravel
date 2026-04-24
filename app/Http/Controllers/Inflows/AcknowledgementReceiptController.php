<?php

namespace App\Http\Controllers\Inflows;

use App\Exports\Inflows\ReceiptExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\AckReceiptStoreRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\Core\UploadFileRequest;
use App\Jobs\ProcessExport;
use App\Models\Activity;
use App\Models\Bank;
use App\Models\Project;
use App\Models\DefaultSignatory;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\MediaFile;
use App\Models\StatusFlag;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class AcknowledgementReceiptController extends Controller
{
    private $moduleClass = AcknowledgementReceipt::class;

    private $kbModulePlural = 'acknowledgement-receipts'; //kebab-case

    private $ucModulePlural; //upper-case words plural form

    private $ucModuleSingle; //upper-case words singular form

    public function __construct()
    {
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? "inflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userside.$moduleGroup.$redirect";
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
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => $this->ucModulePlural.' for '.$organization->name],
        ];
        $listedStatus = listStatuses('acknowledgement-receipts', '');

        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $receipts = $this->moduleClass::organizationWide()
            ->with([
                'moneyable.currency',
                'statusFlags',
                'creator',
            ])
            ->search($search)
            ->statusSort($status, $listedStatus)
            ->journalEntryFilter($request->has_journal_entry, 'amount')
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
            ->sortable()
            ->latest();

        $receipts = setSessionDateRangePaginate($request, 'receipts', $receipts, 'received_date');
        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('receipts'));
        }

        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'organization', 'receipts', 'listedStatus')
        );
    }

    public function create()
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $this->ucModuleSingle Entry for ".$organization->name],
        ];
        $banks = Bank::all();

        $projects = Project::organizationWide()
            ->select([
                'id',
                'code',
                'name'
            ])
            ->get();

        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'banks', 'projects')
        );
    }

    public function store(AckReceiptStoreRequest $request)
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $receipt = $this->moduleClass::create([
            'organization_id' => $organization->id,
            'received_from' => $request->received_from,
            'amount' => $request->amount,
            'bank_id' => $request->bank_id,
            'project_id' => $request->project_id,
            'type' => $request->type,
            'branch' => $request->branch,
            'reference' => $request->reference,
            'terms' => $request->terms,
            'purpose' => $request->purpose,
            'receiver' => $request->receiver,
            'receiver_position' => $request->receiver_position,
            'received_date' => $request->received_date ?? date('Y-m-d'),
            'creator_id' => auser()->id,
        ]);
        $receipt->statusFlags()->save(new StatusFlag([
            'name' => $request->status == 'Draft' ? 'Draft' : 'Pending',
        ]));
        createSignatories($receipt, $request);

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($receipt->code))
            ->withSuccess("$this->ucModuleSingle saved!");
    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $receipt = $this->moduleClass::where('code', $decipher)->first();
        $this->authorize('view', $receipt, $this->moduleClass);
        if ($receipt && $receipt->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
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

            return view(
                $this->getReturnPath('show', 1),
                compact('breadcrumbs', 'organization', 'receipt', 'activities', 'signatories', 'cipher')
            );
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function edit($cipher)
    {
        $organization = $this->getOrganization();
        $receipt = $this->moduleClass::whereCode(decrypt($cipher))
            ->lockForUpdate()->first();

        if ($receipt->currentStatus()->name != 'Draft') {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withInfo('Cannot update resource on not draft status');
        }

        $this->authorize('update', $receipt, $this->moduleClass);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Edit $this->ucModuleSingle Entry for $organization->name #$receipt->code"],
        ];

        $banks = Bank::all();

        $projects = Project::organizationWide()
            ->select([
                'id',
                'code',
                'name'
            ])
            ->get();

        return view(
            $this->getReturnPath('edit', 1),
            compact('breadcrumbs', 'organization', 'receipt', 'banks', 'projects')
        );
    }

    public function update(AckReceiptStoreRequest $request, $cipher)
    {
        $decipher = decrypt($cipher);
        $receipt = $this->moduleClass::organizationWide()
            ->where('code', $decipher)->first();

        if ($receipt->currentStatus()->name != 'Draft') {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withInfo('Cannot update resource on not draft status');
        }

        $this->authorize('update', $receipt, $this->moduleClass);
        $receipt->update([
            'organization_id' => auser()->active_organization_id,
            'received_from' => $request->received_from,
            'amount' => $request->amount,
            'bank_id' => $request->bank_id,
            'project_id' => $request->project_id,
            'type' => $request->type,
            'branch' => $request->branch,
            'reference' => $request->reference,
            'terms' => $request->terms,
            'purpose' => $request->purpose,
            'receiver' => $request->receiver,
            'receiver_position' => $request->receiver_position,
            'received_date' => $request->received_date ?? date('Y-m-d'),
        ]);

        if ($receipt->currentStatus()->name != $request->status) {
            $receipt->statusFlags()->save(new StatusFlag([
                'name' => $request->status,
            ]));
        }

        if ($request->signatories && count($request->signatories) > 0) {
            createSignatories($receipt, $request);
        }
        tracelog($receipt, 'updated');

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle updated!");
    }

    public function destroy($id)
    {
        $receipt = $this->moduleClass::findOrFail($id);
        $this->authorize('delete', $receipt, $this->moduleClass);
        $receipt->delete();
        // tracelog($receipt, 'deleted');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $receipts = $this->moduleClass::find($bulkids);
        foreach ($receipts as $receipt) {
            $receipt->delete();
            // tracelog($receipt, 'deleted');
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function upload(UploadFileRequest $request, $cipher)
    {

        $receipt = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($receipt) {
            $receipt->uploaded_date = date('Y-m-d H:i:s');
            $path = null;
            $basicName = null;

            $uuid = Str::uuid();
            $receipt->uuid = $uuid;
            $obfusedEntryCode = obfuscate($receipt->code);
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanFilename = Str::slug($originalFilename);
                $obfuscateFilename = obfuscate($originalFilename);
                $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
                $filename = obfuscate($receipt->organization->code)."/$this->kbModulePlural/$obfusedEntryCode/ff/".$basicName;
                $path = $filename;
                storeSftpFile($path, $file);
            }
            $media = new MediaFile([
                'name' => $basicName ?? "$receipt->code - Document Link",
                'uuid' => $uuid,
                'attachment' => $path,
                'document_link' => request()->get('entity_document_link'),
                'type' => 'ff',
                'creator_id' => auser()->id,
            ]);
            $receipt->attachments()->save($media);
            $receipt->attachment = $path;
            $receipt->saveQuietly();
            $receipt->statusFlags()->save(new StatusFlag([
                'name' => 'Received',
            ]));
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
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "$this->ucModulePlural Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $receipts = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('receipts'));
        }

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'receipts')
        );
    }

    public function forceDelete($id)
    {
        $receipt = $this->moduleClass::organizationWide()
            ->withTrashed()
            ->where('id', $id)
            ->firstOrFail();
        $this->authorize('delete', $receipt, $this->moduleClass);
        $receipt->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry permanently deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $receipts = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($receipts as $re) {
            $re->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $receipt = $this->moduleClass::organizationWide()
            ->withTrashed()
            ->findOrFail($id);
        $this->authorize('restore', $receipt, $this->moduleClass);
        $receipt->restore();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $receipts = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($receipts as $re) {
            $re->restore();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been restored!');
    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');
        $search = $request->get('search', '');

        $status = $request->get('status', '');

        $exportClass = new ReceiptExport(
            $organization->id, 
            $search,
            $startdate, 
            $enddate, 
            $status
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    protected function preparePdf($cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $receipt = $this->moduleClass::where('code', $decipher)->first();

        $documentView = "portal.inflows.{$this->kbModulePlural}.document";

        $html = view('_partials.displays.pdf-generation-template', compact('organization', 'receipt', 'documentView', 'cipher'))->render();

        $pdfContent = Browsershot::html($html)
            ->format('A4')
            ->showBackground()
            ->margins(10, 10, 10, 10)
            ->noSandbox()
            ->timeout(30)
            ->disableJavascript()
            ->pdf();

        return [
            'receipt' => $receipt,
            'pdfContent' => $pdfContent,
        ];
    }

    public function printPdf($cipher)
    {
        $data = $this->preparePdf($cipher);

        $pdfPath = storage_path("app/public/{$data['receipt']->code}.pdf");

        file_put_contents($pdfPath, $data['pdfContent']); 
        
        $pdfUrl = asset("storage/{$data['receipt']->code}.pdf");

        return view('_partials.functions.pdf-print', compact('pdfUrl'));
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Acknowledgement_Receipt-{$data['receipt']->code}.pdf",
        ]);

    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Acknowledgement_Receipt-{$data['receipt']->code}.pdf",
        ]);

    }
}
