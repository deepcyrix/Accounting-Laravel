<?php

namespace App\Console\Commands\Purge;

use Illuminate\Console\Command;
use Spatie\Activitylog\Models\Activity;

class PurgeOldVouchers extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'purge:vouchers {--model=} {--organization=}';

    /**
     * The console command description.
     */
    protected $description = 'Permanently delete voucher records older than today with related morph data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now()->startOfDay();
        $organization_id = $this->option('organization');
        $modelMap = [
            'cash' => \App\Models\Outflows\CashVoucher::class,
            'check' => \App\Models\Outflows\CheckVoucher::class,
            'petty' => \App\Models\Outflows\PettyCashVoucher::class,
            'telex' => \App\Models\Outflows\TelexVoucher::class,
            'dv' => \App\Models\Outflows\Voucher::class,
        ];

        $selected = $this->option('model');
        $modelsToPurge = [];

        if ($selected) {
            $selected = strtolower($selected);
            if (!isset($modelMap[$selected])) {
                $this->error("Invalid model option. Allowed: " . implode(', ', array_keys($modelMap)));
                return Command::INVALID;
            }
            $modelsToPurge = [$modelMap[$selected]];
        } else {
            $modelsToPurge = array_values($modelMap);
        }

        $totalPurged = 0;

        foreach ($modelsToPurge as $modelClass) {
            $entries = $modelClass::withTrashed()
                ->when($organization_id, function($query) use($organization_id){
                    $query->where('organization_id', $organization_id);
                })
                ->whereDate('created_at', '<', $today)
                ->get();

            $count = 0;
            foreach ($entries as $entry) {
                // Update related bank transactions if any
                if (method_exists($entry, 'bankTransactions')) {
                    foreach ($entry->bankTransactions as $transaction) {
                        $transaction->update(['recon_status' => 'unreconciled']);
                    }
                    $entry->bankTransactions()->detach();
                }

                // Remove Activity logs
                Activity::where('subject_type', get_class($entry))
                    ->where('subject_id', $entry->id)
                    ->delete();

                // Detach from PaymentRequests (many-to-many)
                if (method_exists($entry, 'paymentRequests')) {
                    $entry->paymentRequests()->detach();
                }

                // Delete morphs
                if (method_exists($entry, 'statusFlags')) {
                    $entry->statusFlags()->delete();
                }

                if (method_exists($entry, 'attachments')) {
                    $entry->attachments()->delete();
                }

                if (method_exists($entry, 'signatories')) {
                    $entry->signatories()->forceDelete();
                }

                // Delete HasMany relations (example: cashItems)
                if (method_exists($entry, 'cashItems')) {
                    foreach ($entry->cashItems()->withTrashed()->get() as $item) {
                        $item->forceDelete();
                    }
                }

                $entry->forceDelete();
                $count++;
            }

            $modelShort = class_basename($modelClass);
            $this->info("Purged {$count} {$modelShort} records older than today.");
            $totalPurged += $count;
        }

        $this->info("Total Purged Voucher Entries: {$totalPurged}");
        return Command::SUCCESS;
    }
}
