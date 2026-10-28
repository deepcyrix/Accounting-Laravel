<?php

namespace App\Http\Controllers\Inflows;

use App\Exports\Inflows\ReceiptExport;
use App\Exports\Inflows\Zip\AcknowledgementReceiptZipExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\AckReceiptStoreRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\Core\UploadFileRequest;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessExportZip;
use App\Models\Activity;
use App\Models\Approvable;
use App\Models\Bank;
use App\Models\Banking\BankAccount;
use App\Models\Customer;
use App\Models\Project;
use App\Models\DefaultSignatory;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\MediaFile;
use App\Models\StatusFlag;
use App\Models\User;
use App\Models\Vendor;
use App\Services\PdfCacheManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;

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
            ->bankReconStatus($request->get('recon_status'), 'amount')
            // ->whenUserHasAnyPermission(
            //     ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            // )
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
            'organization_branch_id' => $request->organization_branch_id,
            'code_optional' => $request->code_optional,
            'received_from' => $request->received_from,
            'amount' => $request->amount,
            // 'bank_id' => $request->bank_id,
            'project_id' => $request->project_id,
            'type' => $request->type,
            // 'branch' => $request->branch,
            // 'reference' => $request->reference,
            'terms' => $request->terms,
            'purpose' => $request->purpose,
            'receiver' => $request->receiver,
            'receiver_position' => $request->receiver_position,
            'received_date' => $request->received_date ?? date('Y-m-d'),
            'creator_id' => auser()->id,
        ]);
        if ($request->bankSelectedOption) {
            $receipt->bank_account_id = $request->bankSelectedOption;
            $bankAccount = BankAccount::find($request->bankSelectedOption);
            $receipt->bank_id = $bankAccount->bank_id;
            $receipt->reference = substr(decrypt($bankAccount->account_number), -4);
            $receipt->saveQuietly();
        }
        if ($request->selectedType == 'customer') {
            $receipt->customer_id = $request->selectedId;
            $receipt->saveQuietly();
        } elseif ($request->selectedType == 'vendor') {
            $receipt->vendor_id = $request->selectedId;
            $receipt->saveQuietly();
        }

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
                ['link' => route($this->getReturnPath('show'), encrypt($receipt->code)), 'name' => "$this->ucModuleSingle Entry details"],
            ];

            if ($receipt->signatories->count() > 0) {
                $signatories = $receipt->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->typeWide($this->kbModulePlural)
                    ->get()->sortBy('level');
            }
            $statuses = listStatuses($this->kbModulePlural, $receipt);
            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $receipt->id)
                ->get();

            return view(
                $this->getReturnPath('show', 1),
                compact('breadcrumbs', 'organization', 'receipt', 'activities', 'signatories', 'cipher', 'statuses')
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
            'organization_branch_id' => $request->organization_branch_id,
            'code_optional' => $request->code_optional,
            'received_from' => $request->received_from,
            'amount' => $request->amount,
            // 'bank_id' => $request->bank_id,
            'project_id' => $request->project_id,
            'type' => $request->type,
            // 'branch' => $request->branch,
            // 'reference' => $request->reference,
            'terms' => $request->terms,
            'purpose' => $request->purpose,
            'receiver' => $request->receiver,
            'receiver_position' => $request->receiver_position,
            'received_date' => $request->received_date ?? date('Y-m-d'),
        ]);

        if ($request->bankSelectedOption) {
            $receipt->bank_account_id = $request->bankSelectedOption;
            $bankAccount = BankAccount::find($request->bankSelectedOption);
            $receipt->bank_id = $bankAccount->bank_id;
            $receipt->reference = substr(decrypt($bankAccount->account_number), -4);
            $receipt->saveQuietly();
        }
        else {
            $receipt->bank_account_id = null;
            $receipt->bank_id = null;
            $receipt->reference = null;
            $receipt->saveQuietly();
        }

        if ($request->selectedType == 'customer') {
            $receipt->customer_id = $request->selectedId;
            $receipt->saveQuietly();
        } elseif ($request->selectedType == 'vendor') {
            $receipt->vendor_id = $request->selectedId;
            $receipt->saveQuietly();
        } else {
            $receipt->customer_id = null;
            $receipt->vendor_id = null;
            $receipt->saveQuietly();
        }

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

    public function received(Request $request, $cipher)
    {
        $this->validate($request, [
            'selectedUserId' => 'required|exists:mysql2.users,id',
            'receivedDate' => 'nullable|date_format:Y-m-d\TH:i',
        ], [
            'selectedUserId.required' => 'Please select a user who received the document',
            'selectedUserId.exists' => 'Selected user not found',
            'receivedDate.date_format' => 'Invalid date and time format',
        ]);

        $organization = $this->getOrganization();
        $receipt = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        $this->authorize('receive', $receipt, $this->moduleClass);

        // Get the selected user who received the document
        $receivingUser = User::findOrFail($request->selectedUserId);

        // Parse the received date and time
        $receivedDateTime = $request->receivedDate
            ? Carbon::createFromFormat('Y-m-d\TH:i', $request->receivedDate)
            : Carbon::now();

        // Update receipt with receiver information
        $receipt->update([
            'receiver' => $receivingUser->first_name . ' ' . $receivingUser->last_name,
            'receiver_position' => $receivingUser->getAttribute('position') ?? 'Staff',
            'received_date' => $receivedDateTime->toDateString(),
            'uploaded_date' => $receivedDateTime,
        ]);

        if ($receipt->latestStatus->name != 'Received') {
            $receipt->statusFlags()->save(new StatusFlag([
                'name' => 'Received',
            ]));
        }

        // Document Stamp Start - Use the receiving user instead of current user
        $position = $receivingUser->userPosition?->select('position')->where('organization_id', $receipt->organization->id)
            ->where('user_id', $receivingUser->id)
            ->first()
            ?->position ?? null;

        $approver = new Approvable([
            'date_approved' => $receivedDateTime->format('Y-m-d H:i:s'),
            'position' => $position ?? 'Staff',
            'creator_id' => $receivingUser->id,
            'organization_id' => $receipt->organization->id,
            'type' => 'receiver',
        ]);
        $receipt->approvers()->save($approver);

        // Document Stamp End

        $receipt->uploaded();

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle has been marked as received by " . $receivingUser->first_name . " " . $receivingUser->last_name . ".");

    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        $startDate = '';
        $endDate = '';
        if ($request->daterange) {
            $ranges = explode(' - ', $request->daterange);
            $startDate = Carbon::createFromFormat('m/d/Y', $ranges[0])->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', $ranges[1])->endOfDay();
        }

        $startdate = $startDate;
        $enddate = $endDate;
        $search = $request->get('search', '');

        $status = $request->get('status', '');

        $exportClass = new ReceiptExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $status,
            $request->get('recon_status')
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function exportZip(ExportRequest $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $this->validate($request, [
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries..',
        ]);
        $organization = auser()->organization;

        $bulkids = explode(',', $request->bulkids);
        $entitiesIds = [];

        // If specific IDs are provided (for checked items), use them
        if ($request->has('bulkids')) {
            $entitiesIds = $bulkids;
        }

        // Gather PDF options from the modal (optional)
        $pdfOptions = $request->input('options', []);
        // The bulk modal posts its stamp controls as flat keys in the request BODY,
        // which getPdfRequestOptions() never sees: that reads the query string, the
        // per-document surface's channel. Normalise them to real booleans here so the
        // export classes and mergeStampConfig() never consume the raw "0"/"1" strings.
        $pdfOptions = normalizeStampFlatKeys(normalizeStampOptions($pdfOptions));

        $exportClass = new AcknowledgementReceiptZipExport(
            $organization->id,
            $entitiesIds,
            $pdfOptions,
        );

        ProcessExportZip::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_pdf_zip_export');

        return redirect()
            ->route(userSide().'.acknowledgement-receipts.index', array_merge(request()->all()))
            ->withInfo('Your ZIP export has begun and will be processed in background.');
    }

    /**
     * Generate PDF content for a acknowledgemnent receipt
     */

    protected function preparePdf($cipher)
    {
        $organization = auser()->organization;
        $receipt = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $documentView = "portal.inflows.acknowledgement-receipts.document";
        $viewType = 'pdf';

        return compact('organization', 'receipt', 'documentView', 'viewType');
    }

    private function generatePdfContent($cipher, array $pdfOptions = [])
    {
        $data = array_merge($this->preparePdf($cipher), $pdfOptions);

        // Create temporary file path
        $tempPdfPath = tempnam(sys_get_temp_dir(), 'pdf_');

        try {
            // Generate and save PDF to temporary location
            Pdf::view('_partials.displays.pdf-generation-template', $data)
                ->format('legal')
                ->margins(5, 5, 5, 5)
                ->save($tempPdfPath);

            // Read the PDF content
            $pdfContent = file_get_contents($tempPdfPath);

            return $pdfContent;
        } catch(\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error generating PDF for Acknowledgement Receipt {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            throw new \RuntimeException('PDF_GENERATION_FAILED');

        } finally {
            // Clean up temporary file
            if (file_exists($tempPdfPath)) {
                unlink($tempPdfPath);
            }
        }
    }

    public function viewPdf(Request $request, $cipher)
    {
        $receipt = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $pdfOptions = getPdfRequestOptions($request, $receipt);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($receipt->id, $receipt->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        $pdfPath = PdfCacheManager::getOrGenerate($receipt->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Acknowledgement_Receipt-' . $receipt->code . '.pdf"',
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $receipt = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $pdfOptions = getPdfRequestOptions($request, $receipt);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($receipt->id, $receipt->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($receipt->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route(userSide().'.acknowledgement-receipts.show', $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->download($pdfPath, "Acknowledgement_Receipt-{$receipt->code}.pdf");
    }

    public function printPdf(Request $request, $cipher)
    {
        $receipt = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $pdfOptions = getPdfRequestOptions($request, $receipt);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($receipt->id, $receipt->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($receipt->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route(userSide().'.acknowledgement-receipts.show', $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Acknowledgement_Receipt-' . $receipt->code . '.pdf"',
        ]);
    }
}
