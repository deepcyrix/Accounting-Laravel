<?php

namespace App\Console\Commands;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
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

    //Other Inflows Status
    const ACTIVE = 'active';

    //All Models
    const INVOICE = 'Invoice';

    const OTHERINFLOW = 'OtherInflow';

    const PAYMENTREQUEST = 'PaymentRequest';

    const BUDGETALLOCATION = 'BudgetAllocation';

    // All invoice types
    const SALES = 'sales';

    const SERVICE = 'service';

    const PROGRESS_BILLING = 'progress-billing';

    protected $signature = 'maxima:due-dates {days : Number of days in due} {--exclude=* : Models to exclude}';

    protected $description = 'Notify all the models based on the given date';

    public function handle()
    {
        /* VALIDATION */
        if ($this->validateDayArgument() === Command::FAILURE) {
            return Command::FAILURE;
        }

        if ($this->option('exclude')) {
            if ($this->validateExcludeOption() === Command::FAILURE) {
                return Command::FAILURE;
            }
        }
        /** END OF VALIDATION */
        $days = $this->argument('days');
        $exclude = $this->option('exclude');

        $today = Carbon::today();

        $targetDate = ($days == 0)
            ? $today->copy()
            : $today->copy()->addDays((int) $days);

        $models = [
            //Model => date column, [status column or statusFlags => array of name of the status]
            Invoice::class => ['due_date', ['collection_status' => ['partial', 'unpaid']], 'Please ensure timely payment and feel free to follow up with the client for payment confirmation.'],
            OtherInflow::class => ['expected_date', ['status' => ['active']], 'Please review and follow up as needed. Thank you.'],
            PaymentRequest::class => ['req_payment_date', ['statusFlags' => ['For Printing', 'Approved','Uploaded PDF', 'WT File Uploaded']], 'Please review and process the payment promptly. Thank you.'],
            BudgetAllocation::class => ['approx_date', ['status' => ['uploaded', 'submitted', 'processed', 'active']], 'Please review and ensure timely preparations. Thank you.'],
            // Add more models here as needed
            // also add the models in const for exclution
        ];

        foreach ($models as $model => $conditions) {
            $data = $this->queryData($model, $targetDate, $conditions[0], $conditions[1], $exclude);
            $this->sendNotifications($data, $days, $conditions[2]);
        }
    }

    private function validateDayArgument(string $key = 'days'): int
    {
        $days = $this->argument($key);

        if ($days === null) {
            $this->error('Argument days is required. Null given');

            return Command::FAILURE;
        }

        if (! is_numeric($days)) {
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
        $acceptedStatus = [self::INVOICE, self::OTHERINFLOW, self::PAYMENTREQUEST, self::BUDGETALLOCATION];

        if (is_array($exclude)) {
            foreach ($exclude as $status) {
                if (! in_array($status, $acceptedStatus, true)) {
                    $sentence = sprintf(
                        "One of the values in exclude is invalid. Use '%s', '%s','%s','%s'",
                        self::INVOICE,
                        self::OTHERINFLOW,
                        self::PAYMENTREQUEST,
                        self::BUDGETALLOCATION
                    );
                    $this->error($sentence);

                    return Command::FAILURE;
                }
            }

            return Command::SUCCESS;
        }

        if (! in_array($exclude, $acceptedStatus)) {
            $sentence = sprintf(
                "Value in exclude is invalid. Use '%s', '%s','%s','%s'",
                self::INVOICE,
                self::OTHERINFLOW,
                self::PAYMENTREQUEST,
                self::BUDGETALLOCATION
            );

            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * @return Collection<int, App\Models\Inflows\Invoice>|null
     */
    private function queryInvoice(Carbon $targetDate, string|array|null $exclude = null): ?Collection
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

    private function queryData(string $model, Carbon $targetDate, string $dateField, array $conditions, array $exclude): ?Collection
    {
        if (in_array(class_basename($model), $exclude)) {
            return null; // Skip querying this model
        }
        $query = $model::query()
            ->with('creator')
            ->whereDate($dateField, '=', $targetDate);

        foreach ($conditions as $key => $values) {
            if ($key == 'statusFlags') {
                $query->whereHas('statusFlags', function ($query) use ($values) {
                    $query->whereIn('name', $values);
                });
            } else {
                $query->whereIn($key, $values);
            }
        }

        return $query->get();
    }

    private function sendNotifications(?Collection $data, int $days, ?string $message = null): void
    {
        if ($data == null || $data->isEmpty()) {
            $this->info("Sent 0 notification for the model with a due date in {$days} days");

            return;
        }

        $modelClass = $data->first()->getMorphClass();
        $this->info("Sent {$data->count()} {$modelClass} notification with a due date in {$days} days");
        if ($message == null) {
            $message = 'Please review and attend to any necessary follow-ups. Much appreciated.';
        }
        $data->map(function ($item) use ($days, $message) {
            Notification::send($item->creator, new InvoiceDueNotification($item, $days, $message));
        });
    }
}
