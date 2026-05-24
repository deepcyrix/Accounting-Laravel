<?php

namespace App\Jobs;

use App\Services\PdfCacheManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class CleanupPdfCacheJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, IsMonitored, Queueable, SerializesModels;

    public $timeout = 120; // 2 minutes

    public function __construct()
    {
        $this->onConnection('redis');
        $this->onQueue('maintenance');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $deletedCount = PdfCacheManager::clearOldCache();

            \Illuminate\Support\Facades\Log::info("PDF cache cleanup completed", [
                'deleted_files' => $deletedCount,
                'executed_at' => now()->toDateTimeString(),
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error during PDF cache cleanup: {$e->getMessage()}", [
                'stack' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }
}
