<?php

namespace App\Http\Controllers\Inflows;

use App\Exports\Inflows\Zip\InvoiceZipExport;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Jobs\ProcessExportZip;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\SalesOrder;
use App\Models\Project;
use App\Models\TaxCode;
use App\Policies\ProgressBillingInvoicePolicy;
use App\Services\PdfCacheManager;
use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;

class ProgressInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        $this->setModuleName('progress-billing-invoices');
    }

    protected $moduleClass = Invoice::class;

    protected $kbModulePlural;

    protected $ucModulePlural;

    protected $ucModuleSingle;

    protected $lcModuleSingle;

    protected $projectPercents = 0;

    protected function setModuleName($kbModulePlural)
    {
        $this->kbModulePlural = $kbModulePlural;
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
        $this->lcModuleSingle = strtolower($this->ucModuleSingle);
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

    public function edit($cipher)
    {
        $organization = $this->getOrganization();
        $invoice = $this->moduleClass::with('invoiceItems.itemBreakdowns', 'invoiceItems.contractTerm')
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('update', [ProgressBillingInvoicePolicy::class, $invoice]);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Update $this->ucModuleSingle for $organization->name"],
        ];

        $projects = Project::organizationWide()->get();
        $orders = SalesOrder::organizationWide()->get();
        $taxcodes = TaxCode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        return view(
            $this->getReturnPath('edit', 1),
            compact('breadcrumbs', 'organization', 'orders', 'taxcodes', 'projects', 'invoice')
        );
    }

    public function forceDelete($id)
    {
        $invoice = $this->moduleClass::organizationWide()
            ->with([
                'invoiceItems' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
        $this->authorize('force-delete', [ProgressBillingInvoicePolicy::class, $invoice]);

        // foreach ($invoice->invoiceItems as $item){
        //     $item->load('contractTerm');
        //     if($item->contractTerm){
        //         $contractTerm = $item->contractTerm;
        //         $contractTerm->invoice_id = null;
        //         $contractTerm->invoice_item_id = null;
        //         $contractTerm->save();
        //     }
        // }
        $invoice->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', ProgressBillingInvoicePolicy::class);
        $bulkids = explode(',', $request->bulkids);
        $invoices = Invoice::withTrashed()->find($bulkids);
        foreach ($invoices as $invoice) {
            foreach ($invoice->invoiceItems as $item){
                if($item->contractTerm){
                    $item->contractTerm->invoice_id = null;
                    $item->contractTerm->invoice_item_id = null;
                    $item->contractTerm->save();
                }
            }
            $invoice->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function exportZip(ExportRequest $request)
    {
        $this->authorize('view-any', ProgressBillingInvoicePolicy::class);
        $this->validate($request, [
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries..',
        ]);
        $organization = auser()->organization;
        $category = moduleCategory('progress-billing-invoices');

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

        $exportClass = new InvoiceZipExport(
            $organization->id,
            $entitiesIds,
            $category,
            $pdfOptions,
        );

        ProcessExportZip::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route(userSide().'.progress-billing-invoices.index', array_merge(request()->all()))
            ->withInfo('Your ZIP export has begun and will be processed in background.');
    }

    /**
     * Generate PDF content for a progress-billing invoice
     */

    protected function preparePdf($cipher)
    {
        $organization = auser()->organization;
        $invoice = $this->moduleClass::organizationWide()
            ->whereCode(decrypt($cipher))
            ->withSum('histories as total_paid', 'collection_history_invoice.amount')
            ->withSum(['invoiceItems as total_non_vat' => function($query){
                $query->where('vat_type', 'NVS');
            }], 'invoice_items.subtotal')
            ->withSum(['debitNotes as total_decrease' => function($query){
                $query->where('amount_type', 'decrease');
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query){
                $query->where('amount_type', 'increase');
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->first();
        $documentView = "portal.inflows.progress-billing-invoices.document";
        $viewType = 'pdf';

        $for_unbilled = 0;
        $project = $invoice->project;
        $contractTerm = null;
        if ($project) {
            foreach ($project->invoices as $invoicex) {
                $for_unbilled += $invoicex->invoiceItems->where('created_at', '<=', $invoice->created_at)->sum('subtotal');
            }
            $contractTerm = $project->terms->where('invoice_id', $invoice->id)->first();
        }

        return compact('organization', 'invoice', 'documentView', 'viewType', 'contractTerm', 'for_unbilled');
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
            \Illuminate\Support\Facades\Log::error("Error generating PDF for Progress Billing Invoice {$e->getMessage()}", [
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
        $invoice = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $pdfOptions = getPdfRequestOptions($request, $invoice);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($invoice->id, $invoice->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        $pdfPath = PdfCacheManager::getOrGenerate($invoice->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Progress_Billing_Invoice-' . $invoice->code . '.pdf"',
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $invoice = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $pdfOptions = getPdfRequestOptions($request, $invoice);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($invoice->id, $invoice->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($invoice->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route(userSide().'.progress-billing-invoices.show', $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->download($pdfPath, "Progress_Billing_Invoice-{$invoice->code}.pdf");
    }

    public function printPdf(Request $request, $cipher)
    {
        $invoice = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $pdfOptions = getPdfRequestOptions($request, $invoice);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($invoice->id, $invoice->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($invoice->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route(userSide().'.progress-billing-invoices.show', $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Progress_Billing_Invoice-' . $invoice->code . '.pdf"',
        ]);
    }
}
