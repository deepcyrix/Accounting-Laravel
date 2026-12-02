<?php

namespace Database\Seeders\SampleData;

use App\Models\Bank;
use App\Models\Banking\AccountType;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankRecon;
use App\Models\Banking\BankStatement;
use App\Models\Banking\BankTransaction;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Database\Seeders\SampleData\Concerns\GeneratesActivityLog;
use Database\Seeders\SampleData\Concerns\GeneratesApprovals;
use Database\Seeders\SampleData\Concerns\GeneratesAttachments;
use Database\Seeders\SampleData\Concerns\GeneratesDates;
use Database\Seeders\SampleData\Concerns\GeneratesDocumentStamp;
use Database\Seeders\SampleData\Concerns\GeneratesStatuses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;
use Throwable;

class BankingSeeder extends Seeder
{
    use GeneratesActivityLog, GeneratesApprovals, GeneratesAttachments, GeneratesDates, GeneratesDocumentStamp, GeneratesStatuses;

    public SampleDataSeeder $config;

    public int $organizationId;

    protected int $organizationUserId;

    public function prepareBankAccount(): BankAccount
    {
        $originalUser = Auth::user();
        $contextUser = $this->resolveOrganizationContextUser();
        $this->organizationUserId = (int) $contextUser->getKey();
        Auth::setUser($contextUser);

        try {
            return $this->ensureBankAccount();
        } finally {
            if ($originalUser) {
                Auth::setUser($originalUser);
            } else {
                Auth::logout();
            }
        }
    }

    public function run(): void
    {
        $originalUser = Auth::user();
        $contextUser = $this->resolveOrganizationContextUser();
        $this->organizationUserId = (int) $contextUser->getKey();
        Auth::setUser($contextUser);

        try {
            $account = $this->ensureBankAccount();
            $this->ensureBankStatements($account);
            $this->seedTransactions($account);
        } finally {
            if ($originalUser) {
                Auth::setUser($originalUser);
            } else {
                Auth::logout();
            }
        }
    }

    protected function resolveOrganizationContextUser(): User
    {
        $membership = function ($query) {
            $query->selectRaw('1')
                ->from('organization_user')
                ->whereColumn('organization_user.user_id', 'users.id')
                ->where('organization_user.organization_id', $this->organizationId);
        };

        $user = null;
        if ($this->config->creatorId) {
            $user = User::on('mysql2')->where('id', $this->config->creatorId)->whereExists($membership)->first();
        }

        $user ??= User::on('mysql2')->whereExists($membership)->orderBy('id')->firstOrFail();
        $user->setAttribute('active_organization_id', $this->organizationId);

        return $user;
    }

    protected function ensureBank(): Bank
    {
        return Bank::on('mysql2')->firstOrCreate(
            ['name' => 'Sample Commercial Bank'],
            ['alias' => 'SCB']
        );
    }

    protected function ensureCurrency(): Currency
    {
        $currency = Currency::on('mysql2')->where('iso_code', 'PHP')->first();

        if ($currency) {
            return $currency;
        }

        $priority = ((int) Currency::on('mysql2')->max('priority')) + 1;
        $currency = new Currency;
        $currency->forceFill([
            'priority' => $priority,
            'iso_code' => 'PHP',
            'name' => 'Philippine Peso',
            'symbol' => '₱',
            'subunit' => 2,
            'subunit_to_unit' => 100,
            'symbol_first' => true,
            'html_entity' => '&#8369;',
            'decimal_mark' => '.',
            'thousands_separator' => ',',
            'iso_numeric' => '608',
        ]);
        $currency->save();

        return $currency;
    }

    protected function ensureBankAccount(): BankAccount
    {
        $account = BankAccount::query()
            ->where('organization_id', $this->organizationId)
            ->where('label', 'Primary Operating Account')
            ->first()
            ?? BankAccount::query()
                ->where('organization_id', $this->organizationId)
                ->orderBy('id')
                ->first();

        if ($account) {
            if ($account->label !== 'Primary Operating Account') {
                $account->label = 'Primary Operating Account';
            }
            if (! $account->account_type_id) {
                $account->account_type_id = AccountType::query()->firstOrCreate(['name' => 'Current Account'])->id;
            }
            if (! $account->currency_id) {
                $currency = $this->ensureCurrency();
                $account->currency_id = $currency->id;
                $account->currency_code = $currency->iso_code;
            }
            if (! $account->bank_id) {
                $account->bank_id = $this->ensureBank()->id;
            }
            if ($account->status !== 'active') {
                $account->status = 'active';
            }
            $account->save();
            $this->ensureBalance(
                $account,
                $this->rangeStart(),
                (float) $account->opening_balance,
                'beginning',
                'Sample opening balance'
            );

            return $account;
        }

        $currency = $this->ensureCurrency();
        $accountType = AccountType::query()->firstOrCreate(['name' => 'Current Account']);
        $openingAt = $this->rangeStart();
        $openingBalance = $this->amountFor('banking');

        $account = new BankAccount;
        $account->organization_id = $this->organizationId;
        $account->bank_id = $this->ensureBank()->id;
        $account->account_number = encrypt('9876543210'.str_pad((string) $this->organizationId, 4, '0', STR_PAD_LEFT));
        $account->account_type_id = $accountType->id;
        $account->currency_id = $currency->id;
        $account->currency_code = (string) $currency->getAttribute('iso_code');
        $account->creator_id = $this->organizationUserId;
        $account->label = 'Primary Operating Account';
        $account->status = 'active';
        $account->opening_balance = $openingBalance;
        $account->opening_date = $openingAt->toDateString();
        $account->conversion_rate = 1;
        $account->description = 'Sample data bank account';
        $account->created_at = $openingAt;
        $account->updated_at = $openingAt;

        $mark = now();
        $account->save();
        $this->backdateObserverActivities($account, $openingAt, $mark);

        $this->ensureBalance($account, $openingAt, $openingBalance, 'beginning', 'Sample opening balance');

        return $account;
    }

    protected function ensureBankStatements(BankAccount $account): void
    {
        $count = min(2, max(0, $this->config->countFor('banking')));

        if ($count === 0) {
            return;
        }

        $start = $this->config->isAppend() ? $this->bankingSequenceStart($account) : 1;

        foreach (range($start, $start + $count - 1) as $index) {
            $at = $this->dateForIndex($index);
            $ref = $this->stableKey('STMT', $account, $index);
            $statement = BankStatement::query()->firstOrCreate(
                [
                    'bank_account_id' => $account->id,
                    'ref' => $ref,
                ],
                [
                    'date' => $at->toDateString(),
                    'description' => "Sample bank statement {$index}",
                    'remarks' => fake()->words(4, true),
                    'created_at' => $at,
                    'updated_at' => $at,
                ]
            );

            if ($statement->wasRecentlyCreated) {
                $mark = now();
                $this->backdateObserverActivities($statement, $at, $mark);
            }
        }
    }

    protected function seedTransactions(BankAccount $account): void
    {
        $this->reconcileSampleRecons($account);
        $this->releaseSampleDocumentLinks($account);
        $this->reconcileSampleTransactions($account);

        $count = $this->config->countFor('banking');
        $start = $this->config->isAppend() ? $this->bankingSequenceStart($account) : 1;
        $runningBalance = $this->config->isAppend()
            ? $this->lastBankingBalance($account)
            : (float) $account->opening_balance;

        $documents = $this->collectDocuments([
            Invoice::query(),
            AcknowledgementReceipt::query(),
            OtherInflow::query(),
            PaymentRequest::query(),
            CashVoucher::query(),
            CheckVoucher::query(),
            TelexVoucher::query(),
            Voucher::query(),
            BudgetAllocation::query(),
            PettyCashVoucher::query(),
        ]);
        $used = [];
        $transactions = [];

        for ($i = 0; $i < $count; $i++) {
            $index = $start + $i;
            $reference = $this->stableKey('BANK-REF', $account, $index);
            $transaction = BankTransaction::query()
                ->where('organization_id', $this->organizationId)
                ->where('bank_account_id', $account->id)
                ->where('reference', $reference)
                ->first();
            $at = $this->dateForIndex($index);
            $isDeposit = $index % 2 === 0;
            $amount = $this->amountFor('banking');
            $level = $transaction?->level ?? $this->nextBankingLevel($account, $at);

            if (! $isDeposit && $amount > $runningBalance) {
                $isDeposit = true;
            }

            $picked = $this->pickDocument($documents, $used);
            if (! $picked) {
                $picked = $this->ensureFallbackDocument($isDeposit, $at, $index, $account);
            }

            $amount = min($amount, max(0, $picked['amount']));
            if ($amount <= 0) {
                $amount = min(10000, max(1, $runningBalance));
                $isDeposit = true;
            }

            $newBalance = round($runningBalance + ($isDeposit ? $amount : -$amount), 2);
            $transaction ??= new BankTransaction;
            $transaction->forceFill([
                'organization_id' => $this->organizationId,
                'code_optional' => $reference,
                'bank_account_id' => $account->id,
                'creator_id' => $this->organizationUserId,
                'level' => $level,
                'date' => $at->copy()->startOfDay(),
                'desc' => ($isDeposit ? 'Deposit for ' : 'Payment for ').$picked['doc']->code,
                'deposit' => $isDeposit ? $amount : null,
                'withdrawal' => $isDeposit ? null : $amount,
                'vat_input' => mt_rand(1, 10) * 100,
                'vat_output' => mt_rand(1, 10) * 100,
                'remarks' => fake()->words(4, true),
                'balance' => $newBalance,
                'reference' => $reference,
                'conversion_rate' => 1,
                'data_source' => 'sample',
                'recon_status' => 'unreconciled',
                'created_at' => $at,
                'updated_at' => $at,
            ]);

            $mark = now();
            $transaction->save();
            $this->backdateObserverActivities($transaction, $at, $mark);

            $allocated = min($amount, $picked['amount']);
            $picked['doc']->bankTransactions()->syncWithoutDetaching([
                $transaction->id => [
                    'outstanding_amount' => max(0, $picked['amount'] - $allocated),
                    'allocated_amount' => $allocated,
                    'created_at' => $at,
                    'updated_at' => $at,
                ],
            ]);

            $this->ensureBalance($account, $at, $newBalance, 'confirmed', "Balance for {$reference}");
            if ($this->config->withAudit) {
                $this->logSample($transaction, 'created', 'created', $at);
            }
            if ($index % 2 === 1) {
                $this->attachSampleFiles($transaction, $at);
            }

            $used[get_class($picked['doc']).':'.$picked['doc']->getKey()] = true;
            $transactions[] = $transaction;
            $runningBalance = $newBalance;
        }

        $this->reconcileSampleBalances($account);
        $this->seedRecons($account, $transactions);
    }

    protected function reconcileSampleTransactions(BankAccount $account): void
    {
        if ($this->config->isAppend()) {
            return;
        }

        $count = $this->config->countFor('banking');
        $keep = $count > 0
            ? collect(range(1, $count))
                ->map(fn ($index) => $this->stableKey('BANK-REF', $account, $index))
                ->all()
            : [];

        BankTransaction::query()
            ->where('organization_id', $this->organizationId)
            ->where('bank_account_id', $account->id)
            ->where('reference', 'like', 'SAMPLE-BANK-REF-'.$this->organizationId.'-'.$account->id.'-%')
            ->whereNotIn('reference', $keep)
            ->get()
            ->each(fn (BankTransaction $transaction) => $transaction->forceDelete());
    }

    protected function releaseSampleDocumentLinks(BankAccount $account): void
    {
        if ($this->config->isAppend()) {
            return;
        }

        foreach ([
            Invoice::query(),
            AcknowledgementReceipt::query(),
            OtherInflow::query(),
            PaymentRequest::query(),
            CashVoucher::query(),
            CheckVoucher::query(),
            TelexVoucher::query(),
            Voucher::query(),
            BudgetAllocation::query(),
            PettyCashVoucher::query(),
        ] as $builder) {
            foreach ($builder->where('organization_id', $this->organizationId)->get() as $document) {
                $document->bankTransactions()
                    ->where('reference', 'like', 'SAMPLE-BANK-REF-'.$this->organizationId.'-'.$account->id.'-%')
                    ->pluck('bank_transactions.id')
                    ->each(fn ($id) => $document->bankTransactions()->detach($id));
            }
        }
    }

    protected function reconcileSampleBalances(BankAccount $account): void
    {
        if ($this->config->isAppend()) {
            return;
        }

        $keep = ['Sample opening balance'];
        $count = $this->config->countFor('banking');
        if ($count > 0) {
            foreach (range(1, $count) as $index) {
                $keep[] = 'Balance for '.$this->stableKey('BANK-REF', $account, $index);
            }
        }

        BankBalance::query()
            ->where('bank_account_id', $account->id)
            ->where(function ($query) use ($account) {
                $query->where('remarks', 'Sample opening balance')
                    ->orWhere('remarks', 'like', 'Balance for SAMPLE-BANK-REF-'.$this->organizationId.'-'.$account->id.'-%');
            })
            ->whereNotIn('remarks', $keep)
            ->get()
            ->each(fn (BankBalance $balance) => $balance->delete());
    }

    protected function resolveCustomer(): Customer
    {
        $customer = Customer::query()->where('organization_id', $this->organizationId)->orderBy('id')->first();

        if ($customer) {
            return $customer;
        }

        $customer = Customer::factory()->create(['organization_id' => $this->organizationId]);
        $this->backdateDoc($customer, $this->rangeStart());

        return $customer;
    }

    protected function resolveVendor(): Vendor
    {
        $vendor = Vendor::query()->where('organization_id', $this->organizationId)->orderBy('id')->first();

        if ($vendor) {
            return $vendor;
        }

        $vendor = Vendor::factory()->create(['organization_id' => $this->organizationId]);
        $this->backdateDoc($vendor, $this->rangeStart());

        return $vendor;
    }

    protected function ensureFallbackDocument(bool $isDeposit, Carbon $at, int $index, BankAccount $account): array
    {
        $direction = $isDeposit ? 'IN' : 'OUT';
        $reference = $this->stableKey("DOC-REF-{$direction}", $account, $index);

        $document = ($isDeposit ? Invoice::query() : CashVoucher::query())
            ->where('organization_id', $this->organizationId)
            ->where(function ($query) use ($reference) {
                $query->where('code_optional', $reference)
                    ->orWhere('remarks', $reference);
            })
            ->first();

        if ($document && ! $document->code_optional) {
            $document->forceFill(['code_optional' => $reference])->save();
        }

        if (! $document) {
            $amount = 1000000.0;
            $document = $isDeposit ? new Invoice : new CashVoucher;
            $referenceParty = $isDeposit ? $this->resolveCustomer() : $this->resolveVendor();
            $document->forceFill($isDeposit ? [
                'organization_id' => $this->organizationId,
                'code_optional' => $reference,
                'customer_id' => $referenceParty->id,
                'creator_id' => $this->organizationUserId,
                'inv_date' => $at->toDateString(),
                'due_date' => $at->toDateString(),
                'ptd' => $amount,
                'balance' => $amount,
                'subtotal' => $amount,
                'total' => $amount,
                'subtotal_sales' => $amount,
                'total_lewt' => $amount,
                'category' => 'sales',
                'remarks' => $reference,
            ] : [
                'organization_id' => $this->organizationId,
                'code_optional' => $reference,
                'payee_id' => $referenceParty->id,
                'creator_id' => $this->organizationUserId,
                'date' => $at->toDateString(),
                'total_amt' => $amount,
                'ewt' => 0,
                'remarks' => $reference,
            ]);
            $document->created_at = $at;
            $document->updated_at = $at;

            $mark = now();
            $document->save();
            $this->backdateModel($document, $at);
            $this->backdateObserverActivities($document, $at, $mark);

            return ['doc' => $document, 'amount' => $amount];
        }

        return ['doc' => $document, 'amount' => $this->docAmount($document)];
    }

    protected function reconcileSampleRecons(BankAccount $account): void
    {
        if ($this->config->isAppend()) {
            return;
        }

        $count = $this->config->countFor('banking');
        $keep = $count > 0
            ? collect(range(1, min(2, $count)))
                ->map(fn ($index) => $this->stableKey('BANK-REF', $account, $index))
                ->all()
            : [];

        $reconIds = BankTransaction::query()
            ->where('organization_id', $this->organizationId)
            ->where('bank_account_id', $account->id)
            ->where('reference', 'like', 'SAMPLE-BANK-REF-'.$this->organizationId.'-'.$account->id.'-%')
            ->whereNotNull('bank_recon_id')
            ->whereNotIn('reference', $keep)
            ->pluck('bank_recon_id')
            ->unique();

        BankRecon::query()
            ->whereIn('id', $reconIds)
            ->get()
            ->each(function (BankRecon $recon) {
                if ($recon->bankTransactions()->exists()) {
                    $recon->delete();
                }
            });
    }

    protected function seedRecons(BankAccount $account, array $transactions): void
    {
        foreach (array_slice($transactions, 0, 2) as $transaction) {
            $at = Carbon::parse($transaction->date)->startOfDay();
            $recon = $transaction->bank_recon_id
                ? BankRecon::query()->find($transaction->bank_recon_id)
                : null;

            if (! $recon) {
                $recon = new BankRecon;
                $recon->bank_account_id = $account->id;
                $recon->organization_id = $this->organizationId;
                $recon->status = 'reconciled';
                $recon->outstanding_balance = 0;
                $recon->created_at = $at;
                $recon->updated_at = $at;

                $mark = now();
                $recon->save();
                $this->backdateObserverActivities($recon, $at, $mark);
            }

            $transaction->bank_recon_id = $recon->id;
            $transaction->recon_status = 'reconciled';
            $transaction->timestamps = false;
            $transaction->save();
            $transaction->timestamps = true;

            if ($this->config->withAudit) {
                $this->logSample($recon, 'created', 'created', $at);
            }
        }
    }

    protected function ensureBalance(
        BankAccount $account,
        Carbon $at,
        float $balance,
        string $status,
        string $remarks
    ): BankBalance {
        $model = BankBalance::query()
            ->where('organization_id', $this->organizationId)
            ->where('bank_account_id', $account->id)
            ->where('date', $at->toDateString())
            ->where('status', $status)
            ->where('remarks', $remarks)
            ->first();

        if (! $model) {
            $model = new BankBalance;
            $model->organization_id = $this->organizationId;
            $model->bank_account_id = $account->id;
            $model->date = $at->toDateString();
            $model->balance = $balance;
            $model->status = $status;
            $model->remarks = $remarks;
            $model->created_at = $at;
            $model->updated_at = $at;
        } else {
            $model->balance = $balance;
            $model->timestamps = false;
        }

        $mark = now();
        $model->save();

        $this->backdateObserverActivities($model, $at, $mark);

        return $model;
    }

    protected function nextBankingLevel(BankAccount $account, Carbon $at): int
    {
        $last = BankTransaction::withTrashed()
            ->where('bank_account_id', $account->id)
            ->whereDate('date', $at->toDateString())
            ->orderByDesc('level')
            ->first();

        return $last ? ((int) $last->level + 1) : 1;
    }

    protected function balanceBefore(BankAccount $account, Carbon $at, int $level): float
    {
        $date = $at->toDateString();
        $previous = BankTransaction::query()
            ->where('organization_id', $this->organizationId)
            ->where('bank_account_id', $account->id)
            ->where(function ($query) use ($date, $level) {
                $query->whereDate('date', '<', $date)
                    ->orWhere(function ($sameDate) use ($date, $level) {
                        $sameDate->whereDate('date', $date)
                            ->where('level', '<', $level);
                    });
            })
            ->orderByDesc('date')
            ->orderByDesc('level')
            ->first();

        return (float) ($previous?->balance ?? $account->opening_balance);
    }

    protected function bankingSequenceStart(BankAccount $account): int
    {
        $pattern = "SAMPLE-BANK-REF-{$this->organizationId}-{$account->id}-%";
        $max = 0;

        foreach (BankTransaction::query()
            ->where('organization_id', $this->organizationId)
            ->where('bank_account_id', $account->id)
            ->where('reference', 'like', $pattern)
            ->pluck('reference') as $reference) {
            if (preg_match('/-(\d+)$/', (string) $reference, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return $max + 1;
    }

    protected function lastBankingBalance(BankAccount $account): float
    {
        $last = BankTransaction::query()
            ->where('organization_id', $this->organizationId)
            ->where('bank_account_id', $account->id)
            ->orderByDesc('date')
            ->orderByDesc('level')
            ->first();

        return (float) ($last?->balance ?? $account->opening_balance);
    }

    protected function dateForIndex(int $index): Carbon
    {
        [$start, $end] = $this->configuredRange();
        $date = $start->copy()->addDays(max(0, $index - 1));

        return $date->gt($end) ? $end->copy() : $date;
    }

    protected function stableKey(string $prefix, BankAccount $account, int|string $index): string
    {
        return sprintf(
            'SAMPLE-%s-%d-%d-%04d',
            $prefix,
            $this->organizationId,
            $account->id,
            (int) $index
        );
    }

    protected function collectDocuments(array $builders): array
    {
        $documents = [];

        foreach ($builders as $builder) {
            foreach ($builder->where('organization_id', $this->organizationId)->get() as $document) {
                $amount = $this->docAmount($document);
                $allocated = (float) $document->bankTransactions()->get()->sum(
                    fn ($transaction) => (float) ($transaction->pivot->allocated_amount ?? 0)
                );
                $remaining = max(0, $amount - $allocated);

                if ($remaining > 0) {
                    $documents[] = ['doc' => $document, 'amount' => $remaining];
                }
            }
        }

        return $documents;
    }

    protected function docAmount(Model $document): float
    {
        try {
            return (float) call_user_func([$document, 'getAmount']);
        } catch (Throwable $e) {
            return 0.0;
        }
    }

    protected function pickDocument(array $pool, array &$used = []): ?array
    {
        $available = array_values(array_filter(
            $pool,
            fn ($item) => ! isset($used[get_class($item['doc']).':'.$item['doc']->getKey()])
        ));

        if ($available === []) {
            return null;
        }

        return $available[array_rand($available)];
    }

    protected function backdateObserverActivities(Model $model, Carbon $at, Carbon $since): void
    {
        Activity::query()
            ->where('subject_type', $model->getMorphClass())
            ->where('subject_id', $model->getKey())
            ->where('created_at', '>=', $since)
            ->get()
            ->each(function (Activity $activity) use ($at) {
                $activity->timestamps = false;
                $activity->created_at = $at;
                $activity->updated_at = $at;
                $activity->saveQuietly();
                $activity->timestamps = true;
            });
    }
}
