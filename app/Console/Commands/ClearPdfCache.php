<?php

namespace App\Console\Commands;

use App\Services\PdfCacheManager;
use Illuminate\Console\Command;

class ClearPdfCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:pdf:clear-cache {--type=old : Type of cache to clear: "old" (older than 24h), "all" (everything)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear PDF cache - remove old files or all organization folders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');

        $this->info('🧹 PDF Cache Cleanup Started...');
        $this->newLine();

        try {
            if ($type === 'all') {
                $this->clearAllCache();
            } else {
                // Default: clear old cache (older than 24 hours)
                $this->clearOldCache();
            }
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            return 1;
        }

        $this->info('✅ PDF Cache Cleanup Completed');
        $this->newLine();
        return 0;
    }

    /**
     * Clear cache files older than 24 hours
     */
    private function clearOldCache()
    {
        $this->info('Clearing cache files older than 24 hours in all organizations...');
        $this->newLine();

        $disk = \Illuminate\Support\Facades\Storage::disk('local_public');
        $orgFolders = $disk->directories('pdf-cache');
        $totalDeleted = 0;

        foreach ($orgFolders as $orgFolder) {
            $orgCode = basename($orgFolder);
            $deletedCount = \App\Services\PdfCacheManager::clearOldCache($orgCode);
            $totalDeleted += $deletedCount;
            $this->line("<fg=gray>✓ {$deletedCount} old files deleted in organization: {$orgCode}</>");
        }

        $this->line("📊 <fg=green>Total deleted: {$totalDeleted} old PDF cache files</>");
    }

    /**
     * Clear all cache files
     */
    private function clearAllCache()
    {
        if (!$this->confirm('⚠️  This will delete ALL cached PDFs for ALL organizations. Continue?')) {
            $this->info('Operation cancelled.');
            return;
        }

        $this->info('Clearing all cached PDFs for all organizations...');
        $this->newLine();

        $disk = \Illuminate\Support\Facades\Storage::disk('local_public');
        $orgFolders = $disk->directories('pdf-cache');
        $deletedCount = 0;
        $failedCount = 0;

        foreach ($orgFolders as $orgFolder) {
            try {
                if ($disk->deleteDirectory($orgFolder)) {
                    $deletedCount++;
                    $this->line("<fg=gray>✓ Deleted folder: {$orgFolder}</>");
                } else {
                    $failedCount++;
                    $this->warn("✗ Failed to delete folder: {$orgFolder}");
                }
            } catch (\Exception $e) {
                $failedCount++;
                $this->warn("✗ Error deleting folder: " . $e->getMessage());
            }
        }

        $this->newLine();
        $this->line("📊 <fg=green>Deleted: {$deletedCount} organization folders</>");
        if ($failedCount > 0) {
            $this->warn("⚠️  Failed: {$failedCount} folders");
        }
    }
}
