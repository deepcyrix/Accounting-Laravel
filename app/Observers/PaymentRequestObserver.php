<?php

namespace App\Observers;

use App\Models\Outflows\PaymentRequest;
use App\Services\PdfCacheManager;

class PaymentRequestObserver
{
    /**
     * Handle the PaymentRequest "updated" event.
     */
    public function updated(PaymentRequest $pr): void
    {
        // Invalidate PDF cache when payment request is updated
        PdfCacheManager::invalidate($pr->organization->code, $pr->id, $pr->getOriginal('updated_at'));

        \Illuminate\Support\Facades\Log::info("PDF cache invalidated for PR {$pr->code} due to update", [
            'pr_id' => $pr->id,
        ]);
    }

    /**
     * Handle the PaymentRequest "deleted" event.
     */
    public function deleted(PaymentRequest $pr): void
    {
        // Clean up PDF cache when payment request is deleted
        PdfCacheManager::invalidate($pr->organization->code, $pr->id);

        \Illuminate\Support\Facades\Log::info("PDF cache cleaned up for deleted PR {$pr->code}", [
            'pr_id' => $pr->id,
        ]);
    }

    /**
     * Handle the PaymentRequest "restored" event.
     */
    public function restored(PaymentRequest $pr): void
    {
        // Cache invalidation for restored items (will regenerate on demand)
        PdfCacheManager::invalidate($pr->organization->code, $pr->id);
    }

    /**
     * Handle the PaymentRequest "force deleted" event.
     */
    public function forceDeleted(PaymentRequest $pr): void
    {
        // Clean up PDF cache when payment request is permanently deleted
        PdfCacheManager::invalidate($pr->organization->code, $pr->id);

        \Illuminate\Support\Facades\Log::info("PDF cache cleaned up for permanently deleted PR {$pr->code}", [
            'pr_id' => $pr->id,
        ]);
    }
}
