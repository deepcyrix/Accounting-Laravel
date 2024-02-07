<?php

namespace App\Console\Commands\Notification;

use App\Models\Organization;
use App\Models\User;
use App\Notifications\TransactionNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class TransactionNotifyCommand extends Command
{
    protected $signature = 'maxima:friendly-reminder {days : Number of days in due by the end of the month}';

    protected $description = 'Notify all the users with organizations a friendly reminder';

    public function handle(): int
    {
        if($this->validateDayArgument() === Command::FAILURE) {
            return Command::FAILURE;
        }

        $days = $this->argument('days');

        $organizations = Organization::with('users')->get();

        /** @param Organization $organization */
        $organizations->map(function ($organization) use ($days) {
            Notification::send($organization->users, new TransactionNotification($days, $organization->icon_logo, $organization->id));
        });

        $userCount = $organizations->sum(fn($organization) => $organization->users->count());

        $this->info("Successfully sent {$userCount} notifications.");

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
}
