<?php

namespace App\Console\Commands\Purge;

use App\Models\Activity;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\ProjectCashAdvance;
use Illuminate\Console\Command;

class PurgeOldCashAdvance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'purge:cash-advances {--model=} {--organization=}';

    protected $description = 'Permanently delete BudgetAllocation older than today with related morph data';

    /**
     * The console command description.
     *
     * @var string
     */

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now()->startOfDay();
        $selectedModel = $this->option('model');
        $organization_id = $this->option('organization');
        $modelsToPurge = [];

        // Determine which model(s) to purge
        if (!$selectedModel) {
            $modelsToPurge = [
                CashAdvance::class,
                ProjectCashAdvance::class,
            ];
        } elseif ($selectedModel === 'ca') {
            $modelsToPurge[] = CashAdvance::class;
        } elseif ($selectedModel === 'pca') {
            $modelsToPurge[] = ProjectCashAdvance::class;
        } else {
            $this->error("Invalid model type. Use 'ca', 'pca', or leave blank to purge both.");
            return Command::FAILURE;
        }

        $totalPurged = 0;

        foreach ($modelsToPurge as $modelClass) {
            $entries = $modelClass::withTrashed()
                ->when($organization_id, function($query) use($organization_id){
                    $query->where('organization_id', $organization_id);
                })
                ->whereDate('created_at', '<', $today)
                ->get();

            foreach ($entries as $entry) {
                // Update related bank transactions
                foreach ($entry->bankTransactions ?? [] as $transaction) {
                    $transaction->update(['recon_status' => 'unreconciled']);
                }

                // Detach bank transactions if relation exists
                if (method_exists($entry, 'bankTransactions')) {
                    $entry->bankTransactions()->detach();
                }

                // Delete related activity logs
                Activity::where('subject_type', get_class($entry))
                    ->where('subject_id', $entry->id)
                    ->delete();

                // Delete morph-related data
                $entry->statusFlags()->delete();
                $entry->attachments()->delete();
                $entry->signatories()->forceDelete();

                // Delete related liquidations (custom handling in boot)
                foreach ($entry->liquidations()->withTrashed()->get() as $liquidation) {
                    $liquidation->forceDelete();
                }

                // Permanently delete the main entry
                $entry->forceDelete();

                $totalPurged++;
            }

            $this->info("Purged " . count($entries) . " records from " . class_basename($modelClass));
        }

        $this->info("Total purged: {$totalPurged} entries.");
        return Command::SUCCESS;
    }
}
