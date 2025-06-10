<?php

namespace App\Console\Commands\Purge;

use Illuminate\Console\Command;
use App\Models\Inflows\OtherInflow;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;

class PurgeOldOtherInflows extends Command
{
    protected $signature = 'purge:other-inflows';

    protected $description = 'Permanently delete OtherInflows older than today with related morph data';

    public function handle()
    {
        $today = now()->startOfDay();

        $inflows = \App\Models\Inflows\OtherInflow::withTrashed()
            ->whereDate('created_at', '<', $today)
            ->get();

        $count = 0;

        foreach ($inflows as $inflow) {
            foreach ($inflow->bankTransactions as $transaction) {
                $transaction->update(['recon_status' => 'unreconciled']);
            }

            // Detach related Bank Transactions
            $inflow->bankTransactions()->detach();

            Activity::where('subject_type', get_class($inflow))
                ->where('subject_id', $inflow->id)
                ->delete();

            // Delete related morphs
            $inflow->statusFlags()->delete();    // Remove status history
            $inflow->attachments()->delete();         // Remove media files (soft delete or hard delete depending on model)
            $inflow->signatories()->forceDelete();         // Remove related signatories

            // Permanently delete the inflow itself
            $inflow->forceDelete();

            $count++;
        }

        $this->info("Purged {$count} OtherInflow records older than today.");
        return Command::SUCCESS;
    }

}
