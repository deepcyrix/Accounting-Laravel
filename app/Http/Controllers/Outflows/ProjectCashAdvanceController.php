<?php

namespace App\Http\Controllers\Outflows;

use App\Services\PdfCacheManager;
use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;

class ProjectCashAdvanceController extends BaseCashAdvanceController
{
    public function __construct()
    {
        $this->setModuleName('project-cash-advances');
    }

    /**
     * Generate PDF content for a cash advance
     */

    protected function preparePdf($cipher)
    {
        $organization = auser()->organization;
        $advanceEntry = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->firstOrFail();
        $documentView = "portal.outflows.project-cash-advances.document-pdf";
        $viewType = 'pdf';

        return compact('organization', 'advanceEntry', 'documentView', 'viewType');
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
            \Illuminate\Support\Facades\Log::error("Error generating PDF for Project Cash Advance {$e->getMessage()}", [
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
        $advanceEntry = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->firstOrFail();
        $pdfOptions = getPdfRequestOptions($request, $advanceEntry);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($advanceEntry->id, $advanceEntry->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        $pdfPath = PdfCacheManager::getOrGenerate($advanceEntry->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Project_Cash_Advance-' . $advanceEntry->code . '.pdf"',
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $advanceEntry = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->firstOrFail();
        $pdfOptions = getPdfRequestOptions($request, $advanceEntry);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($advanceEntry->id, $advanceEntry->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($advanceEntry->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->download($pdfPath, "Project_Cash_Advance-{$advanceEntry->code}.pdf");
    }

    public function printPdf(Request $request, $cipher)
    {
        $advanceEntry = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->firstOrFail();
        $pdfOptions = getPdfRequestOptions($request, $advanceEntry);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($advanceEntry->id, $advanceEntry->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($advanceEntry->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Project_Cash_Advance-' . $advanceEntry->code . '.pdf"',
        ]);
    }
}
