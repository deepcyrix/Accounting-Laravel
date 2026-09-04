<?php

namespace App\Console\Commands\OneTimeUse;

use App\Models\Banking\BankAccount;
use App\Models\Inflows\AcknowledgementReceipt;
use Illuminate\Console\Command;

class BackfillAcknowledgementReceiptBankAccounts extends Command
{
    protected $signature = 'maxima:one-time:backfill-acknowledgement-receipt-bank-accounts
        {organization_id? : Organization ID whose acknowledgement receipts should be backfilled}
        {--dry-run : Preview changes without updating the database}';

    protected $description = 'Link existing acknowledgement receipts to bank accounts using the account last four digits';

    public function handle(): int
    {
        $organizationArgument = $this->argument('organization_id');

        if ($organizationArgument === null) {
            do {
                $organizationArgument = $this->ask('What is the organization ID?');

                if (!ctype_digit((string) $organizationArgument) || (int) $organizationArgument < 1) {
                    $this->error('Please enter a valid organization ID.');
                    $organizationArgument = null;
                }
            } while ($organizationArgument === null);
        }

        $organizationId = (int) $organizationArgument;
        $dryRun = (bool) $this->option('dry-run');
        $accountsByLastFour = $this->getAccountsByLastFour($organizationId);

        $stats = [
            'matched' => 0,
            'ambiguous' => 0,
            'unmatched' => 0,
        ];

        $this->info(($dryRun ? '[dry-run] ' : '') . 'Scanning acknowledgement receipts for organization ' . $organizationId . '...');

        AcknowledgementReceipt::query()
            ->where('organization_id', $organizationId)
            ->whereNull('bank_account_id')
            ->whereNotNull('reference')
            ->where('reference', '!=', '')
            ->orderBy('id')
            ->chunkById(500, function ($receipts) use (&$stats, $accountsByLastFour, $dryRun): void {
                foreach ($receipts as $receipt) {
                    $lastFour = $this->normalizeLastFour($receipt->reference);
                    $matches = $lastFour === null
                        ? collect()
                        : ($accountsByLastFour[$lastFour] ?? collect());

                    if ($matches->count() === 0) {
                        $stats['unmatched']++;
                        $this->line("Unmatched: {$receipt->code} (reference: {$receipt->reference})");
                        continue;
                    }

                    if ($matches->count() > 1) {
                        $stats['ambiguous']++;
                        $this->warn("Ambiguous: {$receipt->code} (reference: {$receipt->reference})");
                        continue;
                    }

                    $account = $matches->first();
                    $stats['matched']++;

                    if ($dryRun) {
                        $this->line("[dry-run] {$receipt->code}: {$receipt->reference} -> bank account #{$account->id}");
                        continue;
                    }

                    $receipt->forceFill([
                        'bank_account_id' => $account->id,
                    ])->saveQuietly();
                }
            });

        $this->newLine();
        $this->table(
            ['Result', 'Count'],
            [
                ['Matched', $stats['matched']],
                ['Ambiguous', $stats['ambiguous']],
                ['Unmatched', $stats['unmatched']],
            ]
        );

        return self::SUCCESS;
    }

    private function getAccountsByLastFour(int $organizationId): array
    {
        $accountsByLastFour = [];

        BankAccount::organizationWide($organizationId)
            ->get()
            ->each(function (BankAccount $account) use (&$accountsByLastFour): void {
                $lastFour = $this->normalizeLastFour($this->decryptAccountNumber($account->account_number));

                if ($lastFour === null) {
                    return;
                }

                $accountsByLastFour[$lastFour] ??= collect();
                $accountsByLastFour[$lastFour]->push($account);
            });

        return $accountsByLastFour;
    }

    private function decryptAccountNumber(?string $accountNumber): ?string
    {
        if ($accountNumber === null || $accountNumber === '') {
            return null;
        }

        try {
            return (string) decrypt($accountNumber);
        } catch (\Throwable $exception) {
            $this->warn('Unable to decrypt a bank account number; skipping that account.');

            return null;
        }
    }

    private function normalizeLastFour(?string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $value);

        if ($digits === null || strlen($digits) < 4) {
            return null;
        }

        return substr($digits, -4);
    }
}
