<?php

namespace App\Console\Commands\Purge;

use App\Models\Outflows\PaymentRequest;
use Illuminate\Console\Command;
use Spatie\Activitylog\Models\Activity;

class PurgeOldPaymentRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'purge:payment-requests {--organization=}';

    /**
     * The console command description.
     */
    protected $description = 'Permanently delete PaymentRequests older than today with related morph data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now()->startOfDay();
        $organization_id = $this->option('organization');

        $count = 0;

        $entries = PaymentRequest::withTrashed()
            ->when($organization_id, function($query) use ($organization_id) {
                $query->where('organization_id', $organization_id);
            })
            ->whereDate('created_at', '<', $today)
            // ->get();
            ->chunkById(100, function ($entries) use (&$count) {
                foreach ($entries as $entry) {
                    $this->purgeEntry($entry);
                    $count++;
                }
            });

        $this->info("Purged {$count} PaymentRequest records older than today.");
        return Command::SUCCESS;
    }

    protected function purgeEntry($entry)
    {
        // Prevent circular deletes
        $entry->unsetRelations();

        // Update related bank transactions if present
        if (method_exists($entry, 'bankTransactions')) {
            foreach ($entry->bankTransactions as $transaction) {
                $transaction->update(['recon_status' => 'unreconciled']);
            }
            $entry->bankTransactions()->detach();
        }

        // Remove related Activity logs
        Activity::where('subject_type', get_class($entry))
            ->where('subject_id', $entry->id)
            ->delete();

        // Delete morph relationships
        $entry->statusFlags()->delete();
        $entry->attachments()->delete();
        $entry->signatories()->forceDelete();
        $entry->paymentRequestItems()->withTrashed()->forceDelete();

        // Detach all ManyToMany vouchers if needed
        foreach ([
            'cashVouchers',
            'checkVouchers',
            'pettyCashVouchers',
            'telexVouchers',
            'disbursementVouchers',
            'budgetAllocations',
        ] as $relation) {
            if (method_exists($entry, $relation)) {
                $entry->$relation()->detach();
            }
        }

        $entry->forceDelete();
    }
}
