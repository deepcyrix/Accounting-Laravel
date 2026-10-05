<?php

namespace App\Exports\Inflows\Zip;

use App\Models\Inflows\Invoice;
use App\Services\PdfCacheManager;
use App\Services\PdfGenerationRateLimiter;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\LaravelPdf\Facades\Pdf;
use ZipArchive;

class InvoiceZipExport
{
    public int $organization_id;
    public array $entryIds;
    public string $category;
    public array $options = [];

    public function __construct(
        int $organization_id,
        array $entryIds = [],
        string $category = 'sales', // default to 'sales', can be 'service' or 'progress'
        array $options = []
    )
    {
        $this->organization_id = $organization_id;
        $this->entryIds = $entryIds;
        $this->category = $category;
        $this->options = $options;
    }

    /**
     * Get models based on filters or IDs
     */
    private function getInvoices(string $category)
    {
        $query = Invoice::query()
            ->where('organization_id', $this->organization_id)
            ->categoryWide($category);

        // If specific IDs are provided, use them
        if (!empty($this->entryIds)) {
            $query->whereIn('id', $this->entryIds);
        }

        return $query->latest()->get();
    }

    /**
     * Generate PDF for a single model (using cache when available)
     * Respects Cloudflare rate limit (1 per 10 seconds) by waiting if necessary
     * Images are converted to base64 data URIs for reliable rendering
     */
    private function generatePdf(Invoice $item)
    {
        try {
            // The bulk export modal posts its stamp controls as flat keys in the
            // request body, so they are translated here. getPdfRequestOptions()
            // reads the query string, which belongs to the per-document surface.
            $stampConfig = resolveStampConfigFromFlatKeys(
                $item->document_type,
                $item->organization_id,
                $this->options
            );

            // Fold the resolved config into the key so a PDF rendered with one field
            // selection is never served for an export asking for another.
            $cacheKey = PdfCacheManager::getCacheKey($item->id, $item->updated_at)
                . '_stamp_' . stampConfigFingerprint($stampConfig);

            // Check if cached
            if (PdfCacheManager::isCached($item->organization->code, $cacheKey)) {
                $cachedPath = PdfCacheManager::getCachedFile($item->organization->code, $cacheKey);
                // return file_get_contents($cachedPath);
            }

            // Wait for rate limit availability (respects Cloudflare free tier: 1 per 10 seconds)
            $userId = \Illuminate\Support\Facades\Auth::id() ?? 'anonymous';
            $waitTime = PdfGenerationRateLimiter::waitForAvailability($userId);
            if ($waitTime > 0) {
                \Illuminate\Support\Facades\Log::info("Waited {$waitTime}s for PDF generation rate limit", ['ca_id' => $item->id]);
            }

            // Generate new PDF
            $organization = $item->organization;
            $documentView = "portal.inflows.{$this->category}-invoices.document";

            // Create temporary file path
            $tempPdfPath = tempnam(sys_get_temp_dir(), 'pdf_');

            $project = $item->project;
            $for_unbilled = 0;
            $contractTerm = null;
            if ($this->category == 'progress-billing') {
                if ($project) {
                    foreach ($project->invoices as $invoicex) {
                        $for_unbilled += $invoicex->invoiceItems->where('created_at', '<=', $item->created_at)->sum('subtotal');
                    }
                    $contractTerm = $project->terms->where('invoice_id', $item->id)->first();
                }
            }

            try {
                // Generate and save PDF to temporary location
                // Template automatically converts SFTP images to data URIs via org-info.blade.php
                // Merge options into view data so templates can react (e.g. hide/show stamp)
                $viewData = ['organization' => $organization, 'invoice' => $item, 'documentView' => $documentView, 'viewType' => 'pdf', 'for_unbilled' => $for_unbilled, 'contractTerm' => $contractTerm];
                if (!empty($this->options)) {
                    $viewData = array_merge($viewData, $this->options);
                }

                // The stamp partial reads the resolved config, not the raw controls.
                $viewData = applyStampConfigToViewData($viewData, $stampConfig);

                Pdf::view('_partials.displays.pdf-generation-template', $viewData)
                    ->format('A4')
                    ->margins(5, 5, 5, 5)
                    ->save($tempPdfPath);

                // Read the PDF content
                $pdfContent = file_get_contents($tempPdfPath);
            } finally {
                // Clean up temporary file
                if (file_exists($tempPdfPath)) {
                    unlink($tempPdfPath);
                }
            }

            // Cache the generated PDF for future use
            PdfCacheManager::savePdf($item->organization->code, $cacheKey, $pdfContent);

            return $pdfContent;
        } catch (\Exception $e) {
            $category = Str::title(str_replace('-', ' ', $this->category));
            \Illuminate\Support\Facades\Log::error("Error generating PDF for {$category} {$item->code}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate ZIP file containing all entry PDFs
     */
    public function generateZip($fileName)
    {
        $entities = $this->getInvoices($this->category);

        if ($entities->isEmpty()) {
            throw new \Exception('No invoices found to export.');
        }

        // Create temporary directory for storage
        $tempDir = storage_path('app/temp-zip-' . uniqid());
        $zipPath = storage_path("app/public/exports/temp/{$fileName}.zip");

        // Ensure the zip export directory exists
        Storage::disk('local_public')->makeDirectory('exports/temp');

        // Create ZIP archive
        $zip = new ZipArchive();
        $zipCreateStatus = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        if ($zipCreateStatus !== true) {
            throw new \Exception("Failed to create ZIP file. Error code: {$zipCreateStatus}");
        }

        try {
            // Variables for Summary
            $countSuccess = 0;
            $countSkipped = 0;
            $successExport = collect([]);
            $skippedExport = collect([]);
            // Add each entry PDF to the ZIP
            foreach ($entities as $entity) {
                try {
                    $pdfContent = $this->generatePdf($entity);

                    $categoryName = Str::studly(Str::singular($this->category));
                    // Add PDF to ZIP with meaningful filename
                    $pdfFileName = "{$categoryName}_{$entity->code}.pdf";
                    $zip->addFromString($pdfFileName, $pdfContent);
                    $countSuccess++;
                    $successExport->push($entity);

                } catch (\Exception $e) {
                    $categoryName = Str::title(str_replace('-', ' ', $this->category));
                    \Illuminate\Support\Facades\Log::warning("Skipping {$categoryName} {$entity->code} due to PDF generation error: " . $e->getMessage());
                    $countSkipped++;
                    $skippedExport->push($entity);
                    // Continue with next entry instead of failing entire export
                    continue;
                }
            }

            // Add a summary file to the ZIP
            $summary = $this->generateSummaryFile(
                $successExport,
                $countSuccess,
                $skippedExport,
                $countSkipped
            );
            $zip->addFromString('EXPORT_SUMMARY.txt', $summary);

            $zip->close();

            return $zipPath;
        } catch (\Exception $e) {
            @unlink($zipPath);
            throw $e;
        }
    }

    /**
     * Generate a summary text file for the ZIP
     */

    private function generateSummaryFile(Collection $successExport, int $countSuccess, Collection $skippedExport, int $countSkipped)
    {
        $categoryName = Str::title(str_replace('-', ' ', $this->category));
        $summary = "{$categoryName} Export Summary\n";
        $summary .= "================================\n";
        $summary .= "Export Date: " . now()->format('Y-m-d H:i:s') . "\n";
        $summary .= "Total Records: " . $countSuccess . "\n";
        $summary .= "\n{$categoryName} Included:\n";
        $summary .= "-------------------------\n";

        foreach ($successExport as $item) {
            $summary .= "Code: {$item->code} | Status: {$item->latestStatus->name} | Amount: " .
                        moneyFormat($item->total) . " |\n";
        }

        $summary .= "\n";
        $summary .= "================================\n";
        $summary .= "Skipped Documents (Due generation error)\n";
        $summary .= "Total Records: " . $countSkipped . "\n";
        $summary .= "-------------------------\n";

        foreach ($skippedExport as $item) {
            $summary .= "Code: {$item->code} | Status: {$item->latestStatus->name} | Amount: " .
                        moneyFormat($item->total) . " |\n";
        }

        return $summary;
    }

}
