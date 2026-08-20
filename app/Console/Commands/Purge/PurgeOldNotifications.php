<?php
// AI-CONTEXT-NOTE:{"R":"Artisan command (maxima:purge-notifications) that deletes database notifications older than N days, optionally scoped by user and/or notification type.","IDD":[{"?":"Signature prefix is built from config('app.name') at construct time so it always matches the {app-name}:purge-notifications naming requirement"},{"?":"Uses App\\Models\\DatabaseNotification (maxima's custom model) instead of the base Illuminate class so the mysql connection and scopes apply"},{"?":"--force bypasses interactive prompts so the scheduler can run it non-interactively"},{"?":"--dry-run guarantees no deletion even when combined with --force"}],"A":[{"!!!":"app/Models/DatabaseNotification.php","CRITICAL":"Command queries this model; changes to table/connection affect the purge"},{"!!":"app/Models/User.php","User is the notifiable_type filter target; user deletions or ID/email changes affect scoping"},{"!":"app/Console/Kernel.php","Add a $schedule->command('maxima:purge-notifications --days=N --force') entry here to run it automatically"},{"?":"config/app.php","The app.name value becomes the command prefix"}],"AB":[{"?":"config/app.php","app.name drives the command signature prefix"},{"?":".env","APP_NAME changes the prefix; DB_CONNECTION affects which DB notifications are read"}],"E":[{"!!!":"php artisan maxima:purge-notifications --days=30 --dry-run","Verify summary table renders and no rows are deleted"},{"!!":"php artisan maxima:purge-notifications --days=30 --user_email=someone@example.com --dry-run","Verify email scoping resolves to a user id"},{"!":"php artisan maxima:purge-notifications --days=30 --force","Verify it runs non-interactively and reports deleted count"},{"?":"Run without args","Verify interactive prompts appear when not forced"},{"*":"Edge cases: 0/negative --days rejected, unknown email returns FAILURE, type filter matches both full class name and data->type key"}]}

namespace App\Console\Commands\Purge;

use App\Models\DatabaseNotification;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PurgeOldNotifications extends Command
{
    /**
     * Built dynamically in the constructor so it always matches
     * config('app.name'), per the naming requirement:
     * {app-name}:purge-notifications
     */
    protected $signature;

    protected $description = 'Purge notifications older than N days, optionally scoped to a user and/or notification type.';

    public function __construct()
    {
        $prefix = Str::slug(config('app.name', 'app'), '');

        $this->signature = "{$prefix}:purge-notifications
            {--days= : Delete notifications older than this many days}
            {--user_id= : Only delete notifications for this User ID}
            {--user_email= : Only delete notifications for this user's email}
            {--type= : Only delete notifications whose type matches this (partial class name ok)}
            {--force : Skip confirmation prompt and skip optional prompts (used by the scheduler)}
            {--dry-run : Show the summary table only — never deletes, even with --force}";

        parent::__construct();
    }

    public function handle(): int
    {
        $force = (bool) $this->option('force');

        $days = $this->resolveDays();
        $userId = $this->resolveUserId($force);

        if ($userId === false) {
            // resolveUserId() returns false only when an email lookup failed
            return self::FAILURE;
        }

        $type = $this->option('type');
        if (!$type && !$force) {
            $type = $this->ask('Filter by notification Type? (leave blank to skip)') ?: null;
        }

        $cutoff = now()->subDays($days);

        $baseQuery = fn () => DatabaseNotification::query()
            ->where('created_at', '<=', $cutoff)
            ->when($userId, fn ($q) => $q->where('notifiable_id', $userId)->where('notifiable_type', User::class))
            ->when($type, function ($q) use ($type) {
                // Matches either the full notification class (e.g. App\Notifications\WelcomeNotification)
                // or the short "type" key stored inside the data JSON (e.g. "welcome").
                $q->where(function ($sub) use ($type) {
                    $sub->where('type', 'like', "%{$type}%")
                        ->orWhere('data->type', $type);
                });
            });

        $count = $baseQuery()->count();

        if ($count === 0) {
            $this->info("No notifications older than {$days} days matched your filters.");
            return self::SUCCESS;
        }

        $range = $baseQuery()->selectRaw('MIN(created_at) as oldest, MAX(created_at) as newest')->first();

        $targetLabel = $userId
            ? "User #{$userId}" . ($this->option('user_email') ? " ({$this->option('user_email')})" : '')
            : 'All Users';

        $this->table(['Filter', 'Value'], [
            ['Target', $targetLabel],
            ['Type', $type ?: 'All types'],
            ['Older than', "{$days} days (cutoff: {$cutoff->toDateString()})"],
            ['Oldest match', $range->oldest],
            ['Newest match', $range->newest],
            ['Matching count', $count],
        ]);

        if ($this->option('dry-run')) {
            $this->comment('Dry run — no notifications were deleted.');
            return self::SUCCESS;
        }

        if (!$force && !$this->confirm("Delete {$count} notification(s)? This cannot be undone.")) {
            $this->warn('Aborted — no notifications were deleted.');
            return self::SUCCESS;
        }

        $deleted = $baseQuery()->delete();

        Log::channel('notification')->info("✔ Deleted {$deleted} notification(s) — Target: {$targetLabel}, Type: " . ($type ?: 'All') . ", Older than: {$days} days.");

        $this->info("✔ Deleted {$deleted} notification(s) — Target: {$targetLabel}, Type: " . ($type ?: 'All') . ", Older than: {$days} days.");

        return self::SUCCESS;
    }

    /**
     * Days is required. If not passed as --days, keep asking until a valid number is given.
     */
    protected function resolveDays(): int
    {
        $days = $this->option('days');

        while (!is_numeric($days) || (int) $days <= 0) {
            $days = $this->ask('How many days old should notifications be before deletion? (required)');

            if ($days !== null && !is_numeric($days)) {
                $this->error('Please enter a valid whole number of days.');
            }
        }

        return (int) $days;
    }

    /**
     * Resolves --user_id / --user_email into a numeric user ID.
     * Returns null when no user scoping applies (deletes for all users),
     * or false when an --user_email was given but no matching user exists.
     */
    protected function resolveUserId(bool $force): int|false|null
    {
        $userId = $this->option('user_id');
        $email = $this->option('user_email');

        // Both optional — only prompt interactively, never during a forced/scheduled run.
        if (!$userId && !$email && !$force) {
            $userId = $this->ask('Target User ID? (leave blank to skip)') ?: null;

            if (!$userId) {
                $email = $this->ask('Target User Email? (leave blank to skip)') ?: null;
            }
        }

        if ($email && !$userId) {
            $user = User::where('email', $email)->first();

            if (!$user) {
                $this->error("No user found with email: {$email}");
                return false;
            }

            $userId = $user->id;
        }

        return $userId ? (int) $userId : null;
    }
}