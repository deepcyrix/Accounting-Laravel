<?php

namespace App\Exports\Outflows\Zip;

use App\Models\Outflows\PaymentRequest;
use App\Models\User;
use App\Services\PdfCacheManager;
use App\Services\PdfGenerationRateLimiter;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Spatie\LaravelPdf\Facades\Pdf;
use ZipArchive;

class PaymentRequestZipExport
{
    public $organization_id;
    public $search;
    public $startDate;
    public $endDate;
    public $status;
    public $has_journal_entry;
    public $selectedApprover;
    public $selectedReviewer;
    public $has_voucher;
    public $has_tax_code;
    public $paymentRequestIds;
    public $options;
    public $requirements_satisfied;

    public function __construct(
        $organization_id,
        $search = '',
        $startDate = null,
        $endDate = null,
        $status = null,
        $has_journal_entry = null,
        $selectedApprover = '',
        $selectedReviewer = '',
        $has_voucher = null,
        $has_tax_code = null,
        $paymentRequestIds = [],
        $options = [],
        $requirements_satisfied = null,
    ) {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
        $this->has_journal_entry = $has_journal_entry;
        $this->selectedApprover = $selectedApprover;
        $this->selectedReviewer = $selectedReviewer;
        $this->has_voucher = $has_voucher;
        $this->has_tax_code = $has_tax_code;
        $this->paymentRequestIds = $paymentRequestIds;
        $this->options = $options;
        $this->requirements_satisfied = $requirements_satisfied;
    }

    /**
     * Get payment requests based on filters or IDs
     */
    private function getPaymentRequests()
    {
        $listedStatus = listStatuses('prf', null);
        $selectedApprover = $this->selectedApprover;
        $selectedReviewer = $this->selectedReviewer;
        $has_voucher = $this->has_voucher;
        $has_tax_code = $this->has_tax_code;

        $query = PaymentRequest::query()
            ->where('organization_id', $this->organization_id);

        // If specific IDs are provided, use them
        if (!empty($this->paymentRequestIds)) {
            $query->whereIn('id', $this->paymentRequestIds);
        } else {
            // Otherwise use filters
            $query->when($has_voucher, function ($q) use ($has_voucher) {
                if ($has_voucher === 'with voucher') {
                    $q->hasRelatedVoucher();
                } else {
                    $q->doesntHaveRelatedVoucher();
                }
            })
                ->when($this->requirements_satisfied === 'true', function ($q) {
                    $q->requirementsSatisfied();
                })
                ->when($this->requirements_satisfied === 'false', function ($q) {
                    $q->requirementsNotSatisfied();
                })
                ->statusSort($this->status, $listedStatus)
                ->journalEntryFilter($this->has_journal_entry)
                ->when($this->selectedApprover, function ($q) use ($selectedApprover) {
                    $user = User::findOrFail($selectedApprover);
                    $q->assignedToUser($user, 'approver');
                })
                ->when($selectedReviewer, function ($q) use ($selectedReviewer) {
                    $user = User::findOrFail($selectedReviewer);
                    $q->assignedToUser($user, 'reviewer');
                })
                ->when($has_tax_code, function ($q) use ($has_tax_code) {
                    $has_tax_code === 'with tax code'
                        ? $q->whereNotNull('tax_code_id')
                        : $q->whereNull('tax_code_id');
                })
                ->search($this->search)
                ->when($this->startDate && $this->endDate, function ($q) {
                    $q->whereBetween('req_payment_date', [$this->startDate, $this->endDate]);
                });
        }

        return $query->latest()->get();
    }

    /**
     * Generate PDF for a single payment request (using cache when available)
     * Respects Cloudflare rate limit (1 per 10 seconds) by waiting if necessary
     * Images are converted to base64 data URIs for reliable rendering
     */
    private function generatePdfForPaymentRequest(PaymentRequest $pr)
    {
        try {
            // The bulk export modal posts its stamp controls as flat keys in the
            // request body, so they are translated here. getPdfRequestOptions()
            // reads the query string, which belongs to the per-document surface.
            $stampConfig = resolveStampConfigFromFlatKeys(
                $pr->document_type,
                $pr->organization_id,
                $this->options
            );

            // Fold the resolved config into the key so a PDF rendered with one field
            // selection is never served for an export asking for another.
            $cacheKey = PdfCacheManager::getCacheKey($pr->id, $pr->updated_at)
                . '_stamp_' . stampConfigFingerprint($stampConfig);

            // Check if cached
            if (PdfCacheManager::isCached($pr->organization->code, $cacheKey)) {
                $cachedPath = PdfCacheManager::getCachedFile($pr->organization->code, $cacheKey);
                // return file_get_contents($cachedPath);
            }

            // Wait for rate limit availability (respects Cloudflare free tier: 1 per 10 seconds)
            $userId = \Illuminate\Support\Facades\Auth::id() ?? 'anonymous';
            $waitTime = PdfGenerationRateLimiter::waitForAvailability($userId);
            if ($waitTime > 0) {
                \Illuminate\Support\Facades\Log::info("Waited {$waitTime}s for PDF generation rate limit", ['pr_id' => $pr->id]);
            }

            // Generate new PDF
            $organization = $pr->organization;
            $documentView = "portal.outflows.payment-requests.document-pdf";

            // Create temporary file path
            $tempPdfPath = tempnam(sys_get_temp_dir(), 'pdf_');

            try {
                // Generate and save PDF to temporary location
                // Template automatically converts SFTP images to data URIs via org-info.blade.php
                $viewData = ['organization' => $organization, 'pr' => $pr, 'documentView' => $documentView, 'viewType' => 'pdf'];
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
            PdfCacheManager::savePdf($pr->organization->code, $cacheKey, $pdfContent);

            return $pdfContent;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error generating PDF for PR {$pr->code}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate ZIP file containing all payment request PDFs
     */
    public function generateZip($fileName)
    {
        $paymentRequests = $this->getPaymentRequests();

        if ($paymentRequests->isEmpty()) {
            throw new \Exception('No payment requests found to export.');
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
            // Add each payment request PDF to the ZIP
            foreach ($paymentRequests as $pr) {
                try {
                    $pdfContent = $this->generatePdfForPaymentRequest($pr);

                    // Add PDF to ZIP with meaningful filename
                    $pdfFileName = "Payment_Request_{$pr->code}.pdf";
                    $zip->addFromString($pdfFileName, $pdfContent);
                    $countSuccess++;
                    $successExport->push($pr);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning("Skipping PR {$pr->code} due to PDF generation error: " . $e->getMessage());
                    $countSkipped++;
                    $skippedExport->push($pr);
                    // Continue with next PR instead of failing entire export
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
        $summary = "Payment Requests Export Summary\n";
        $summary .= "================================\n";
        $summary .= "Export Date: " . now()->format('Y-m-d H:i:s') . "\n";
        $summary .= "Total Records: " . $countSuccess . "\n";
        $summary .= "\nPayment Requests Included:\n";
        $summary .= "-------------------------\n";

        foreach ($successExport as $pr) {
            $summary .= "Code: {$pr->code} | Status: {$pr->latestStatus->name} | Amount: " .
                        moneyFormat($pr->total_amt) . " | Date: {$pr->req_payment_date->format('Y-m-d')}\n";
        }

        $summary .= "\n";
        $summary .= "================================\n";
        $summary .= "Skipped Documents (Due generation error)\n";
        $summary .= "Total Records: " . $countSkipped . "\n";
        $summary .= "-------------------------\n";

        foreach ($skippedExport as $pr) {
            $summary .= "Code: {$pr->code} | Status: {$pr->latestStatus->name} | Amount: " .
                        moneyFormat($pr->total_amt) . " | Date: {$pr->req_payment_date->format('Y-m-d')}\n";
        }

        return $summary;
    }
}
