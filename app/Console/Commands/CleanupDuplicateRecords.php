<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inflows\Invoice;
use Spatie\Activitylog\Models\Activity;

class CleanupDuplicateRecords extends Command
{
    protected $signature = 'cleanup:duplicates';
    protected $description = 'Delete duplicate statusFlags and activity logs from invoices, keeping only the oldest';

    public function handle()
    {
        $this->info('Starting cleanup of duplicate records...');

        $this->cleanupStatusFlags();
        $this->cleanupActivityLogs();

        $this->info('Cleanup completed successfully.');
    }

    private function cleanupStatusFlags()
    {
        $this->info('Cleaning up duplicate statusFlags...');

        $invoices = Invoice::with(['statusFlags' => function ($query) {
            $query->where('name', 'Partially collected')->orderBy('created_at');
        }])->get();

        foreach ($invoices as $invoice) {
            $statuses = $invoice->statusFlags->where('name', 'Partially collected');

            if ($statuses->count() > 1) {
                $oldestStatus = $statuses->first();
                $statuses->where('id', '!=', $oldestStatus->id)->each->delete();
                $this->info("Removed duplicate statusFlags for Invoice ID: {$invoice->id}");
            }
        }
    }

    private function cleanupActivityLogs()
    {
        $this->info('Cleaning up duplicate activity logs...');

        $activities = Activity::where('subject_type', Invoice::class)
            ->where('description', 'set to partially collected')
            ->get()
            ->groupBy('subject_id');

        foreach ($activities as $invoiceId => $logs) {
            if ($logs->count() > 1) {
                $oldestLog = $logs->sortBy('created_at')->first();
                $logs->where('id', '!=', $oldestLog->id)->each->delete();
                $this->info("Removed duplicate activity logs for Invoice ID: {$invoiceId}");
            }
        }
    }
}
