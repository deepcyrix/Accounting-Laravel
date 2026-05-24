<?php

namespace App\Exports\Outflows\Zip;

use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\User;
use App\Services\PdfCacheManager;
use App\Services\PdfGenerationRateLimiter;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Spatie\LaravelPdf\Facades\Pdf;
use ZipArchive;

class BudgetAllocationZipExport
{
    public $organization_id;
    public $entryIds;
    public $model_type;

    public function __construct(
        $organization_id,
        $entryIds = [],
        $model_type = 'allocation' // default to 'allocation', can be 'period'
    )
    {
        $this->organization_id = $organization_id;
        $this->entryIds = $entryIds;
        $this->model_type = $model_type;
    }
    
    /**
     * Get models based on filters or IDs
     */
    private function getBudgetAllocations()
    {
        $listedStatus = listStatuses('budget-allocations', null);

        $query = BudgetAllocation::query()
            ->where('organization_id', $this->organization_id);

        // If specific IDs are provided, use them
        if (!empty($this->entryIds)) {
            $query->whereIn('id', $this->entryIds);
        } 

        return $query->latest()->get();
    }

    private function getBudgetAllocationPeriods()
    {
        $query = BudgetAllocationPeriod::query()
            ->where('organization_id', $this->organization_id);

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
    private function generatePdf(BudgetAllocation $item)
    {
        try {
            $cacheKey = PdfCacheManager::getCacheKey($item->id, $item->updated_at);

            // Check if cached
            if (PdfCacheManager::isCached($item->organization->code, $cacheKey)) {
                $cachedPath = PdfCacheManager::getCachedFile($item->organization->code, $cacheKey);
                return file_get_contents($cachedPath);
            }

            // Wait for rate limit availability (respects Cloudflare free tier: 1 per 10 seconds)
            $userId = \Illuminate\Support\Facades\Auth::id() ?? 'anonymous';
            $waitTime = PdfGenerationRateLimiter::waitForAvailability($userId);
            if ($waitTime > 0) {
                \Illuminate\Support\Facades\Log::info("Waited {$waitTime}s for PDF generation rate limit", ['ca_id' => $item->id]);
            }

            // Generate new PDF
            $organization = $item->organization;
            $documentView = "portal.outflows.budget-allocations.document";

            // Create temporary file path
            $tempPdfPath = tempnam(sys_get_temp_dir(), 'pdf_');

            try {
                // Generate and save PDF to temporary location
                // Template automatically converts SFTP images to data URIs via org-info.blade.php
                Pdf::view('_partials.displays.pdf-generation-template', ['organization' => $organization, 'allocation' => $item, 'documentView' => $documentView, 'viewType' => 'pdf'])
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
            \Illuminate\Support\Facades\Log::error("Error generating PDF for Budget Allocation {$item->code}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate ZIP file containing all entry PDFs
     */
    public function generateZip($fileName)
    {
        if ($this->model_type == 'allocation') {
            $entities = $this->getBudgetAllocations();
        } else {
            $entities = $this->getBudgetAllocationPeriods();
        }
        

        if ($entities->isEmpty()) {
            throw new \Exception('No budget allocations found to export.');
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
                    if ($this->model_type == 'allocation') {
                        $pdfContent = $this->generatePdf($entity);

                        // Add PDF to ZIP with meaningful filename
                        $pdfFileName = "Budget_Allocation_{$entity->code}.pdf";
                        $zip->addFromString($pdfFileName, $pdfContent);
                        $countSuccess++;
                        $successExport->push($entity);
                    } else {
                        $allocations = $entity->budgetAllocations;
                        foreach ($allocations as $allocation) {
                            $pdfContent = $this->generatePdf($allocation);

                            // Add PDF to ZIP with meaningful filename
                            $pdfFileName = "Budget_Allocation_{$allocation->code}.pdf";
                            $zip->addFromString($pdfFileName, $pdfContent);
                            $countSuccess++;
                            $successExport->push($allocation);
                        }
                    }

                    
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning("Skipping Budget Allocation {$entity->code} due to PDF generation error: " . $e->getMessage());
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
        $summary = "Budget Allocations Export Summary\n";
        $summary .= "================================\n";
        $summary .= "Export Date: " . now()->format('Y-m-d H:i:s') . "\n";
        $summary .= "Total Records: " . $countSuccess . "\n";
        $summary .= "\nBudget Allocations Included:\n";
        $summary .= "-------------------------\n";

        foreach ($successExport as $item) {
            $summary .= "Code: {$item->code} | Status: {$item->latestStatus->name} | Amount: " .
                        moneyFormat($item->total_amt) . " |\n";
        }

        $summary .= "\n";
        $summary .= "================================\n";
        $summary .= "Skipped Documents (Due generation error)\n";
        $summary .= "Total Records: " . $countSkipped . "\n";
        $summary .= "-------------------------\n";

        foreach ($skippedExport as $item) {
            $summary .= "Code: {$item->code} | Status: {$item->latestStatus->name} | Amount: " .
                        moneyFormat($item->total_amt) . " |\n";
        }

        return $summary;
    }
}
