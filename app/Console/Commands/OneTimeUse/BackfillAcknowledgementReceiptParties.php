<?php

namespace App\Console\Commands\OneTimeUse;

use App\Models\Customer;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Vendor;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class BackfillAcknowledgementReceiptParties extends Command
{
    protected $signature = 'maxima:one-time:backfill-acknowledgement-receipt-parties
        {organization_id? : Organization ID whose acknowledgement receipts should be backfilled}
        {--dry-run : Preview changes without updating the database}';

    protected $description = 'Link existing acknowledgement receipts to matching customers or vendors';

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

        $receipts = AcknowledgementReceipt::query()
            ->where('organization_id', $organizationId)
            ->whereNull('customer_id')
            ->whereNull('vendor_id')
            ->whereNotNull('received_from')
            ->where('received_from', '!=', '')
            ->orderBy('id');

        $stats = [
            'matched' => 0,
            'ambiguous' => 0,
            'unmatched' => 0,
        ];

        $this->info(($dryRun ? '[dry-run] ' : '') . 'Scanning acknowledgement receipts for organization ' . $organizationId . '...');

        $receipts->chunkById(500, function ($batch) use ($organizationId, $dryRun, &$stats): void {
            foreach ($batch as $receipt) {
                $match = $this->findPartyMatch($receipt->received_from, $organizationId);

                if ($match === null) {
                    $stats['unmatched']++;
                    $this->line("Unmatched: {$receipt->code} ({$receipt->received_from})");
                    continue;
                }

                if ($match['ambiguous']) {
                    $stats['ambiguous']++;
                    $this->warn("Ambiguous: {$receipt->code} ({$receipt->received_from})");
                    continue;
                }

                $stats['matched']++;
                $label = ucfirst($match['type']) . ' #' . $match['id'];

                if ($dryRun) {
                    $this->line("[dry-run] {$receipt->code}: {$receipt->received_from} -> {$label}");
                    continue;
                }

                $column = $match['type'] === 'customer' ? 'customer_id' : 'vendor_id';
                $receipt->forceFill([$column => $match['id']])->saveQuietly();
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

    /**
     * Return one unique customer/vendor match, or an ambiguous/unmatched result.
     */
    private function findPartyMatch(string $receivedFrom, int $organizationId): ?array
    {
        $receivedFrom = $this->normalize($receivedFrom);

        if ($receivedFrom === '') {
            return null;
        }

        $exactMatches = collect();

        $customers = Customer::organizationWide($organizationId)
            ->where('is_active', true)
            ->get();

        $vendors = Vendor::organizationWide($organizationId)
            ->where('is_active', true)
            ->get();

        foreach ($customers as $customer) {
            if ($this->normalize($customer->entry) === $receivedFrom) {
                $exactMatches->push(['type' => 'customer', 'id' => $customer->id]);
            }
        }

        foreach ($vendors as $vendor) {
            if ($this->normalize($vendor->entry) === $receivedFrom) {
                $exactMatches->push(['type' => 'vendor', 'id' => $vendor->id]);
            }
        }

        if ($exactMatches->count() === 1) {
            return $exactMatches->first() + ['ambiguous' => false];
        }

        if ($exactMatches->count() > 1) {
            return ['ambiguous' => true];
        }

        $likeMatches = collect();
        $pattern = '%' . addcslashes($receivedFrom, '%_\\') . '%';

        $customers = Customer::organizationWide($organizationId)
            ->where('is_active', true)
            ->where(function ($query) use ($pattern) {
                $query->where('company_name', 'like', $pattern)
                    ->orWhereRaw("TRIM(CONCAT_WS(' ', first_name, middle_name, last_name)) LIKE ?", [$pattern]);
            })
            ->get();

        $vendors = Vendor::organizationWide($organizationId)
            ->where('is_active', true)
            ->where(function ($query) use ($pattern) {
                $query->where('company_name', 'like', $pattern)
                    ->orWhereRaw("TRIM(CONCAT_WS(' ', first_name, middle_name, last_name)) LIKE ?", [$pattern]);
            })
            ->get();

        foreach ($customers as $customer) {
            if ($this->isLikeMatch($receivedFrom, $customer->entry)) {
                $likeMatches->push(['type' => 'customer', 'id' => $customer->id]);
            }
        }

        foreach ($vendors as $vendor) {
            if ($this->isLikeMatch($receivedFrom, $vendor->entry)) {
                $likeMatches->push(['type' => 'vendor', 'id' => $vendor->id]);
            }
        }

        if ($likeMatches->count() === 1) {
            return $likeMatches->first() + ['ambiguous' => false];
        }

        if ($likeMatches->count() > 1) {
            return ['ambiguous' => true];
        }

        return null;
    }

    private function isLikeMatch(string $receivedFrom, ?string $entry): bool
    {
        $entry = $this->normalize($entry);

        return $entry !== '' && (Str::contains($entry, $receivedFrom) || Str::contains($receivedFrom, $entry));
    }

    private function normalize(?string $value): string
    {
        return Str::of((string) $value)
            ->lower()
            ->replaceMatches('/\s+/', ' ')
            ->trim()
            ->toString();
    }
}
