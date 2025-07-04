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
    protected $signature = 'purge:payment-requests';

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
        $entries = PaymentRequest::withTrashed()
            ->whereDate('created_at', '<', $today)
            ->get();

        $count = 0;

        foreach ($entries as $entry) {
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
            $entry->statusFlags()->delete();         // status history
            $entry->attachments()->delete();         // media files
            $entry->signatories()->forceDelete();    // signatories

            // Delete HasMany items
            foreach ($entry->paymentRequestItems()->withTrashed()->get() as $item) {
                $item->forceDelete();
            }

            // Detach all ManyToMany vouchers if needed
            $entry->cashVouchers()->detach();
            $entry->checkVouchers()->detach();
            $entry->pettyCashVouchers()->detach();
            $entry->telexVouchers()->detach();
            $entry->disbursementVouchers()->detach();
            $entry->budgetAllocations()->detach();

            // Finally delete the PaymentRequest
            $entry->forceDelete();

            $count++;
        }

        $this->info("Purged {$count} PaymentRequest records older than today.");
        return Command::SUCCESS;
    }
}
