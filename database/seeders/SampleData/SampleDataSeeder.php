<?php

namespace Database\Seeders\SampleData;

use App\Models\Organization;
use App\Models\User;
use Closure;
use Database\Seeders\SampleData\Concerns\GeneratesActivityLog;
use Database\Seeders\SampleData\Concerns\GeneratesApprovals;
use Database\Seeders\SampleData\Concerns\GeneratesAttachments;
use Database\Seeders\SampleData\Concerns\GeneratesDates;
use Database\Seeders\SampleData\Concerns\GeneratesDocumentStamp;
use Database\Seeders\SampleData\Concerns\GeneratesStatuses;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class SampleDataSeeder extends Seeder
{
    use GeneratesActivityLog, GeneratesApprovals, GeneratesAttachments, GeneratesDates, GeneratesDocumentStamp, GeneratesStatuses;

    public const TARGET_ORGANIZATION_ID = 10;

    public const FALLBACK_ACTOR_ID = 1;

    public string $from = '2024-01-01';

    public string $to = '2027-03-31';

    public array $organizationIds = [self::TARGET_ORGANIZATION_ID];

    public ?int $creatorId = null;

    public array $only = [];

    public int $countPerSeeder = 10;

    public array $amountRanges = [
        'invoices' => [12000, 230500],
        'acknowledgement-receipts' => [1000, 500000],
        'other-inflows' => [500, 150000],
        'payment-requests' => [1000, 250000],
        'cash-advances' => [2000, 150000],
        'project-cash-advances' => [5000, 300000],
        'cash-vouchers' => [500, 100000],
        'check-vouchers' => [500, 100000],
        'petty-cash-vouchers' => [500, 100000],
        'telex-vouchers' => [500, 100000],
        'vouchers' => [500, 100000],
        'budget-allocations' => [5000, 500000],
        'banking' => [50000, 500000],
    ];

    public string $statusMode = 'random';

    public bool $withApprovals = true;

    public bool $withAttachments = true;

    public bool $withStamps = true;

    public bool $withAudit = true;

    public bool $uploadFiles = true;

    public bool $bankAccountPrepared = false;

    public ?int $randomSeed = null;

    public array $seeders = [
        'invoices' => InflowInvoiceSeeder::class,
        'acknowledgement-receipts' => InflowAcknowledgementReceiptSeeder::class,
        'other-inflows' => InflowOtherInflowSeeder::class,
        'payment-requests' => OutflowPaymentRequestSeeder::class,
        'cash-advances' => OutflowCashAdvanceSeeder::class,
        'project-cash-advances' => OutflowProjectCashAdvanceSeeder::class,
        'cash-vouchers' => OutflowCashVoucherSeeder::class,
        'check-vouchers' => OutflowCheckVoucherSeeder::class,
        'petty-cash-vouchers' => OutflowPettyCashVoucherSeeder::class,
        'telex-vouchers' => OutflowTelexVoucherSeeder::class,
        'vouchers' => OutflowVoucherSeeder::class,
        'budget-allocations' => OutflowBudgetAllocationSeeder::class,
        'banking' => BankingSeeder::class,
    ];

    protected array $workflowActors = [];

    public function run(): void
    {
        $this->applyEnvironmentOverrides();

        if ($this->randomSeed !== null) {
            mt_srand($this->randomSeed);
        }

        $originalAuthenticatedUser = $this->currentAuthenticatedUser();
        $originalPermissionsTeamId = $this->currentPermissionsTeamId();
        $originalCreatorId = $this->creatorId;
        $failures = [];

        try {
            $organizationIds = $this->resolveOrganizationIds();
            if ($organizationIds === []) {
                $this->warn('SampleDataSeeder: no usable organizations found — nothing seeded. '
                    .'Create an organization with at least one user first.');

                return;
            }

            foreach ($organizationIds as $orgId) {
                $orgId = (int) $orgId;
                $creator = $this->resolveCreator($orgId, $this->creatorId);

                if (! $creator) {
                    $this->warn("SampleDataSeeder: no users found for organization {$orgId} — skipping.");

                    continue;
                }

                $originalActiveOrg = $creator->active_organization_id;

                try {
                    if ($creator->active_organization_id !== $orgId) {
                        $creator->active_organization_id = $orgId;
                        $creator->save();
                    }

                    $this->authenticate($creator);
                    $this->setPermissionsTeamId($orgId);
                    $this->creatorId = $creator->id;
                    $this->info("SampleDataSeeder: organization {$orgId} as user {$creator->id} "
                        ."({$creator->first_name} {$creator->last_name})");

                    $this->bankAccountPrepared = false;

                    try {
                        $this->prepareBankAccountInTransactions($orgId);
                    } catch (Throwable $e) {
                        $this->recordFailure('bank-account', $orgId, $e, $failures);

                        continue;
                    }

                    foreach ($this->seeders as $key => $class) {
                        if ($this->only !== [] && ! in_array($key, $this->only, true)) {
                            continue;
                        }

                        try {
                            $this->runSeederInTransactions($class, $orgId);
                        } catch (Throwable $e) {
                            $this->recordFailure($key, $orgId, $e, $failures);
                        }
                    }
                } finally {
                    try {
                        $this->logout();
                        if ($originalAuthenticatedUser) {
                            $this->authenticate($originalAuthenticatedUser);
                        }
                    } finally {
                        $creator->active_organization_id = $originalActiveOrg;
                        $creator->save();
                        $this->creatorId = $originalCreatorId;
                    }
                }
            }

            if ($failures !== []) {
                throw new RuntimeException(implode(' | ', array_column($failures, 'message')));
            }

            $this->info('SampleDataSeeder: done.');
        } finally {
            try {
                if ($originalAuthenticatedUser && $this->currentAuthenticatedUser() !== $originalAuthenticatedUser) {
                    $this->logout();
                    $this->authenticate($originalAuthenticatedUser);
                }
            } finally {
                $this->setPermissionsTeamId($originalPermissionsTeamId);
                $this->creatorId = $originalCreatorId;
            }
        }
    }

    protected function prepareBankAccountInTransactions(int $organizationId): void
    {
        $this->runSeederInTransactions(BankingSeeder::class, $organizationId, true);
    }

    protected function runSeederInTransactions(string $class, int $organizationId, bool $bankAccountOnly = false): void
    {
        $this->transaction('mysql2', function () use ($class, $organizationId, $bankAccountOnly) {
            $this->transaction('mysql', function () use ($class, $organizationId, $bankAccountOnly) {
                $seeder = new $class;
                if (is_object($this->container)) {
                    $seeder->setContainer($this->container);
                }
                if (is_object($this->command)) {
                    $seeder->setCommand($this->command);
                }
                $seeder->config = $this;
                $seeder->organizationId = $organizationId;
                if ($bankAccountOnly) {
                    $seeder->prepareBankAccount();

                    return;
                }
                $seeder->run();
            });
        });
        if ($bankAccountOnly) {
            $this->bankAccountPrepared = true;
        }
    }

    protected function recordFailure(string $key, int $organizationId, Throwable $exception, array &$failures): void
    {
        $message = "SampleDataSeeder: [{$key}] failed on organization {$organizationId}: {$exception->getMessage()}";
        $failures[] = ['key' => $key, 'organization_id' => $organizationId, 'message' => $message];

        if (is_object($this->command)) {
            $this->command->error($message);
        }
        $this->reportException($exception);
    }

    protected function transaction(string $connection, Closure $callback): mixed
    {
        return DB::connection($connection)->transaction($callback);
    }

    protected function currentAuthenticatedUser(): ?User
    {
        return Auth::user();
    }

    protected function authenticate(User $user): void
    {
        Auth::login($user);
    }

    protected function logout(): void
    {
        Auth::logout();
    }

    protected function currentPermissionsTeamId(): int|string|null
    {
        return getPermissionsTeamId();
    }

    protected function setPermissionsTeamId($teamId): void
    {
        setPermissionsTeamId($teamId);
    }

    protected function reportException(Throwable $exception): void
    {
        report($exception);
    }

    protected function info(string $message): void
    {
        if (is_object($this->command)) {
            $this->command->info($message);
        }
    }

    protected function warn(string $message): void
    {
        if (is_object($this->command)) {
            $this->command->warn($message);
        }
    }

    protected function applyEnvironmentOverrides(): void
    {
        if ($envFrom = env('SEED_DATE_FROM')) {
            $this->from = (string) $envFrom;
        }
        if ($envTo = env('SEED_DATE_TO')) {
            $this->to = (string) $envTo;
        }
        if ($envMode = env('SEED_STATUS_MODE')) {
            $this->statusMode = (string) $envMode;
        }
        if (($envSftp = env('SEED_SFTP_UPLOAD')) !== null) {
            $this->uploadFiles = filter_var($envSftp, FILTER_VALIDATE_BOOLEAN);
        }
    }

    protected function resolveOrganizationIds(): array
    {
        $resolved = [];

        foreach (array_unique(array_map('intval', $this->organizationIds)) as $organizationId) {
            if (Organization::on('mysql2')->find($organizationId)) {
                $resolved[] = $organizationId;

                continue;
            }

            $this->warn("SampleDataSeeder: organization {$organizationId} not found — skipped.");
        }

        return $resolved;
    }

    public function actorsFor(int $organizationId): array
    {
        if (isset($this->workflowActors[$organizationId])) {
            return $this->workflowActors[$organizationId];
        }

        $remaining = $this->rankActorsByRole($organizationId);
        $actors = [];
        $backfilled = [];

        foreach (['preparer', 'reviewer', 'approver'] as $role) {
            $actor = array_shift($remaining);

            if ($actor) {
                $actors[$role] = $actor;

                continue;
            }

            $fallback = $this->fallbackActor($organizationId);

            if (! $fallback) {
                $this->warn("SampleDataSeeder: organization {$organizationId} has no members and user "
                    .self::FALLBACK_ACTOR_ID.' does not exist — approval trails are skipped.');

                continue;
            }

            $backfilled[] = $role;
            $actors[$role] = $fallback;
        }

        if ($backfilled !== []) {
            $this->warn("SampleDataSeeder: organization {$organizationId} has no spare members — using user "
                .self::FALLBACK_ACTOR_ID.' as '.implode(' and ', $backfilled).' and attaching them to the organization.');
        }

        return $this->workflowActors[$organizationId] = $actors;
    }

    protected function organizationMembers(int $organizationId): Collection
    {
        return User::on('mysql2')
            ->whereExists(function ($query) use ($organizationId) {
                $query->selectRaw('1')
                    ->from('organization_user')
                    ->whereColumn('organization_user.user_id', 'users.id')
                    ->where('organization_user.organization_id', $organizationId);
            })
            ->orderBy('id')
            ->get();
    }

    protected function rankActorsByRole(int $organizationId): array
    {
        $priority = $this->rolePriorities($organizationId);

        return $this->organizationMembers($organizationId)
            ->sortBy(fn ($member) => [$priority[$member->getKey()] ?? 2, $member->getKey()])
            ->values()
            ->all();
    }

    protected function rolePriorities(int $organizationId): array
    {
        $rows = DB::connection('mysql2')
            ->table(config('permission.table_names.model_has_roles').' as assignments')
            ->join('roles as r', 'r.id', '=', 'assignments.role_id')
            ->where('assignments.active_organization_id', $organizationId)
            ->whereIn('r.name', ['Administrator', 'Supervisor'])
            ->get(['assignments.model_id', 'r.active_organization_id']);

        $priorities = [];

        foreach ($rows as $row) {
            $userId = (int) $row->model_id;
            $candidate = $row->active_organization_id === null ? 1 : 0;

            if (! isset($priorities[$userId]) || $candidate < $priorities[$userId]) {
                $priorities[$userId] = $candidate;
            }
        }

        return $priorities;
    }

    protected function fallbackActor(int $organizationId): ?User
    {
        $user = User::on('mysql2')->find(self::FALLBACK_ACTOR_ID);

        if (! $user) {
            return null;
        }

        $membership = DB::connection('mysql2')->table('organization_user')
            ->where('organization_id', $organizationId)
            ->where('user_id', $user->getKey());

        if (! $membership->exists()) {
            $membership->insert([
                'organization_id' => $organizationId,
                'user_id' => $user->getKey(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $user;
    }

    protected function resolveCreator(int $organizationId, ?int $explicit): ?User
    {
        $members = $this->organizationMembers($organizationId);

        if ($explicit && ($match = $members->firstWhere('id', $explicit))) {
            return $match;
        }

        if ($explicit) {
            $this->warn("SampleDataSeeder: user {$explicit} is not a member of organization {$organizationId} — using the resolved preparer instead.");
        }

        $actors = $this->actorsFor($organizationId);

        if (isset($actors['preparer'])) {
            return $actors['preparer'];
        }

        return $members->first();
    }
}
