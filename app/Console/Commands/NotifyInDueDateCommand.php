<?php

namespace App\Console\Commands;

use App\Models\Inflows\Invoice;
use App\Notifications\InvoiceDueNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification;

class NotifyInDueDateCommand extends Command
{
    // Collection status
    const PARTIALLY_PAID = 'partial';
    const FULLY_PAID = 'paid';
    const UNPAID = 'unpaid';

    // All invoice types
    const SALES = 'sales';
    const SERVICE = 'service';
    const PROGRESS_BILLING = 'progress-billing';

    protected $signature = 'maxima:due-dates {days : Number of days in due} {--exclude=* : Type of invoice to exclude}';

    protected $description = 'Notify all the models based on the given date';

    public function handle()
    {
        /* VALIDATION */
        if (Command::FAILURE === $this->validateDayArgument()) {
            return Command::FAILURE;
        }

        if ($this->option('exclude')) {
            if (Command::FAILURE === $this->validateExcludeOption()) {
                return Command::FAILURE;
            }
        }
        /** END OF VALIDATION */
        $days = $this->argument('days');
        $exclude = $this->option('exclude');

        $today = Carbon::today();

        $targetDate = ($days == 0)
            ? $today->copy()
            : $today->copy()->addDays($days);

        $invoices = $this->queryInvoice($targetDate, $exclude);

        if ($invoices == null) {
            $this->info("Sent 0 invoice notification with a due date in {$days} days");

            return Command::SUCCESS;
        }

        if ($invoices->count() <= 0) {
            $this->info("Sent 0 invoice notification with a due date in {$days} days");

            return Command::SUCCESS;
        }

        $invoices->map(function (Invoice $invoice) use ($days) {
            Notification::send($invoice->creator, new InvoiceDueNotification($invoice, $days));
        });

        $this->info("Sent {$invoices->count()} invoice notification with a due date in {$days} days");

        return Command::SUCCESS;
    }

    private function validateDayArgument(string $key = 'days'): int
    {
        $days = $this->argument($key);

        if ($days === null) {
            $this->error('Argument days is required. Null given');

            return Command::FAILURE;
        }

        if (!is_numeric($days)) {
            $this->error("Argument days must be an integer. {$days} given.");

            return Command::FAILURE;
        }

        if ((int) $days < 0) {
            $this->error('Day cannot be a negative integer');

            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    private function validateExcludeOption(string $key = 'exclude'): int
    {
        $exclude = $this->option($key);

        // Add or remove this according to the category if invoice table
        $acceptedStatus = [self::SALES, self::PROGRESS_BILLING, self::SERVICE];

        if (is_array($exclude)) {
            foreach ($exclude as $status) {
                if (!in_array($status, $acceptedStatus, true)) {
                    $sentence = sprintf(
                        "One of the values in exclude is invalid. Use '%s', '%s', and '%s'",
                        self::SALES,
                        self::PROGRESS_BILLING,
                        self::SERVICE
                    );
                    $this->error($sentence);

                    return Command::FAILURE;
                }
            }

            return Command::SUCCESS;
        }

        if (!in_array($exclude, $acceptedStatus)) {
            $sentence = sprintf(
                "Value in exclude is invalid. Use '%s', '%s', and '%s'",
                self::SALES,
                self::PROGRESS_BILLING,
                self::SERVICE
            );

            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * @return Collection<int, App\Models\Inflows\Invoice>|null
     */
    private function queryInvoice(Carbon $targetDate, string|array $exclude = null): ?Collection
    {
        $invoice = Invoice::query()
            ->with('creator')
            ->whereDate('due_date', '=', $targetDate)
            ->whereIn('collection_status', [self::PARTIALLY_PAID, self::UNPAID]);

        if ($exclude) {
            if (is_array($exclude)) {
                $invoice->whereNotIn('category', $exclude);
            }

            if (is_string($exclude)) {
                $invoice->where('category', '!=', $exclude);
            }
        }

        return $invoice->get();
    }
}
