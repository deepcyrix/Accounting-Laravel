<?php
namespace App\Http\Controllers\Inflows;

use App\Exports\Inflows\Zip\InvoiceZipExport;
use App\Http\Requests\Core\ExportRequest;
use App\Jobs\ProcessExportZip;
use App\Policies\SalesInvoicePolicy;
use App\Services\PdfCacheManager;
use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;

class SalesInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        $this->setModuleName('sales-invoices');
    }

    public function exportZip(ExportRequest $request)
    {
        $this->authorize('view-any', SalesInvoicePolicy::class);
        $this->validate($request, [
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries..',
        ]);
        $organization = auser()->organization;
        $category = moduleCategory('sales-invoices');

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
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_pdf_zip_export');

        return redirect()
            ->route(userSide().'.sales-invoices.index', array_merge(request()->all()))
            ->withInfo('Your ZIP export has begun and will be processed in background.');
    }

    /**
     * Generate PDF content for a sales invoice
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
        $documentView = "portal.inflows.sales-invoices.document";
        $viewType = 'pdf';

        return compact('organization', 'invoice', 'documentView', 'viewType');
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
            \Illuminate\Support\Facades\Log::error("Error generating PDF for Sales Invoice {$e->getMessage()}", [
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
            'Content-Disposition' => 'inline; filename="Sales_Invoice-' . $invoice->code . '.pdf"',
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
                ->route(userSide().'.sales-invoices.show', $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->download($pdfPath, "Sales_Invoice-{$invoice->code}.pdf");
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
                ->route(userSide().'.sales-invoices.show', $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Sales_Invoice-' . $invoice->code . '.pdf"',
        ]);
    }

}
