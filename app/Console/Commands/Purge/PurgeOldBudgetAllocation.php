<?php

namespace App\Console\Commands\Purge;

use Illuminate\Console\Command;
use Spatie\Activitylog\Models\Activity;

class PurgeOldBudgetAllocation extends Command
{
    protected $signature = 'purge:budget-allocations';

    protected $description = 'Permanently delete BudgetAllocation older than today with related morph data';

    public function handle()
    {
        $today = now()->startOfDay();

        $allocations = \App\Models\Outflows\BudgetAllocation::withTrashed()
            ->whereDate('created_at', '<', $today)
            ->get();

        $count = 0;

        foreach ($allocations as $allocation) {
            foreach ($allocation->bankTransactions as $transaction) {
                $transaction->update(['recon_status' => 'unreconciled']);
            }

            // Detach related Bank Transactions
            $allocation->bankTransactions()->detach();

            Activity::where('subject_type', get_class($allocation))
                ->where('subject_id', $allocation->id)
                ->delete();

            // Delete related morphs
            $allocation->statusFlags()->delete();    // Remove status history
            $allocation->attachments()->delete();         // Remove media files (soft delete or hard delete depending on model)
            $allocation->signatories()->forceDelete();         // Remove related signatories

            // Permanently delete the inflow itself
            $allocation->forceDelete();

            $count++;
        }

        $this->info("Purged {$count} BudgetAllocation records older than today.");
        return Command::SUCCESS;
    }
}
