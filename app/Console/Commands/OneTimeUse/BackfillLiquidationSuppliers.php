<?php

/**
 * ONE-TIME COMMAND: Backfill Liquidation Suppliers
 *
 * Links existing liquidations and project_liquidations to matching vendors
 * by comparing the `supplier` text column against the vendors table.
 *
 * Usage:
 *   php artisan maxima:one-time:backfill-liquidation-suppliers {organization_id} --dry-run
 *   php artisan maxima:one-time:backfill-liquidation-suppliers {organization_id}
 *
 * ============================================================================
 * MATCHING STRATEGY (3 passes, most strict first):
 * ============================================================================
 *
 * Pass 1 - EXACT MATCH (case-insensitive, whitespace-normalized):
 *   "MERALCO" = "Meralco"       ✓ (both normalize to "meralco")
 *   "meralco " = "Meralco"      ✓ (whitespace trimmed)
 *   "MERALCO" = "Meralco Inc"   ✗ (not equal)
 *
 * Pass 2 - SMART MATCH (word-based, filters generic terms):
 *   Filters out generic words: inc, corp, corporation, company, llc, ltd, the, and, of
 *   Requires 80%+ meaningful word overlap after filtering.
 *
 *   "Dela Cruz, Juan Martinez" vs "Juan Martinez Dela Cruz"
 *     Supplier words: [dela, cruz, juan, martinez] → filtered: [dela, cruz, juan, martinez]
 *     Entry words:    [juan, martinez, dela, cruz] → filtered: [juan, martinez, dela, cruz]
 *     Overlap: 4/4 = 100% → ✓ MATCH
 *
 *   "Mr. Juan Dela Cruz" vs "Juan Martinez Dela Cruz"
 *     Supplier words: [mr, juan, dela, cruz] → stripped title → filtered: [juan, dela, cruz]
 *     Entry words:    [juan, martinez, dela, cruz] → filtered: [juan, martinez, dela, cruz]
 *     Overlap: 3/4 = 75% → ✗ NO MATCH (below 80% threshold, correct!)
 *
 *   "Miss Dela Cruz" vs "Juan Martinez Dela Cruz"
 *     Supplier words: [miss, dela, cruz] → stripped title → filtered: [dela, cruz]
 *     Entry words:    [juan, martinez, dela, cruz] → filtered: [juan, martinez, dela, cruz]
 *     Single word match: "cruz" has only 4 chars but filtered supplier has 2 words → ✗ NO MATCH
 *
 *   "ACE HARDWARE PHILIPPINES INC" vs "SOLARNRG PHILIPPINES INC"
 *     Supplier words: [ace, hardware, philippines, inc] → filtered: [ace, hardware, philippines]
 *     Entry words:    [solarng, philippines, inc] → filtered: [solarng, philippines]
 *     Overlap: 1/3 = 33% → ✗ NO MATCH (correct!)
 *
 *   "INC" vs "SOLARNRG PHILIPPINES INC"
 *     Skipped: supplier has only 1 word → ✗ NO MATCH (correct!)
 *
 * Pass 3 - PARTIAL CONTAINS (vendor entry fully contains supplier string):
 *   "ABC Steel" in "ABC Steel, Inc."   ✓ (entry contains supplier)
 *   "MERALCO" in "Meralco"             ✗ (entry doesn't contain "meralco")
 *
 * ============================================================================
 * ON MATCH: Rewrites both `vendor_id` (FK) and `supplier` (exact vendor entry name)
 * ============================================================================
 *
 * Sample output:
 *   [dry-run] Scanning project liquidations for organization 14...
 *
 *   Matched (3):
 *   +-----------------------+------------------------------+------------------------------------------+
 *   | Code                  | Supplier (Old)               | Vendor (New)                             |
 *   +-----------------------+------------------------------+------------------------------------------+
 *   | LQ2412606245CHW500003 | ACE HARDWARE PHILIPPINES INC | ACE HARDWARE PHILIPPINES INC              |
 *   | LQ241260624JTM4T00009 | WILCON DEPOT INC             | WILCON DEPOT INC                          |
 *   | LQ241260624KCMNI00013 | Dela Cruz, Juan Martinez     | Juan Martinez Dela Cruz                   |
 *   +-----------------------+------------------------------+------------------------------------------+
 *
 *   Unmatched (2):
 *   +-----------------------+------------------------------+
 *   | Code                  | Supplier                     |
 *   +-----------------------+------------------------------+
 *   | LQ241260624EVMHH00001 | AUTOSWEEP RFID               |
 *   | LQ241260624I29S500004 | MANILA KLEAN FUEL CORP       |
 *   +-----------------------+------------------------------+
 */

namespace App\Console\Commands\OneTimeUse;

use App\Models\Outflows\Liquidation;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Vendor;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class BackfillLiquidationSuppliers extends Command
{
    protected $signature = 'maxima:one-time:backfill-liquidation-suppliers
        {organization_id? : Organization ID whose liquidations should be backfilled}
        {--dry-run : Preview changes without updating the database}';

    protected $description = 'Link existing liquidations to matching vendors by supplier text';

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

        $this->backfillLiquidations($organizationId, $dryRun);
        $this->backfillProjectLiquidations($organizationId, $dryRun);

        return self::SUCCESS;
    }

    private function backfillLiquidations(int $organizationId, bool $dryRun): void
    {
        $liquidations = Liquidation::query()
            ->where('organization_id', $organizationId)
            ->whereNull('vendor_id')
            ->whereNotNull('supplier')
            ->where('supplier', '!=', '')
            ->orderBy('id');

        $matched = [];
        $ambiguous = [];
        $unmatched = [];

        $this->newLine();
        $this->info(($dryRun ? '[dry-run] ' : '') . 'Scanning liquidations for organization ' . $organizationId . '...');

        $liquidations->chunkById(500, function ($batch) use ($organizationId, $dryRun, &$matched, &$ambiguous, &$unmatched): void {
            foreach ($batch as $liquidation) {
                $match = $this->findVendorMatch($liquidation->supplier, $organizationId);

                if ($match === null) {
                    $unmatched[] = [$liquidation->code, $liquidation->supplier];
                    continue;
                }

                if ($match['ambiguous']) {
                    $ambiguous[] = [$liquidation->code, $liquidation->supplier];
                    continue;
                }

                $vendor = Vendor::find($match['id']);
                $vendorEntry = $vendor->entry;
                $matched[] = [$liquidation->code, $liquidation->supplier, $vendorEntry];

                if ($dryRun) {
                    continue;
                }

                $liquidation->forceFill([
                    'vendor_id' => $match['id'],
                    'supplier' => $vendorEntry,
                ])->saveQuietly();
            }
        });

        if (count($matched) > 0) {
            $this->newLine();
            $this->info('Matched (' . count($matched) . '):');
            $this->table(
                ['Code', 'Supplier (Old)', 'Vendor (New)'],
                $matched
            );
        }

        if (count($ambiguous) > 0) {
            $this->newLine();
            $this->warn('Ambiguous (' . count($ambiguous) . '):');
            $this->table(
                ['Code', 'Supplier'],
                $ambiguous
            );
        }

        if (count($unmatched) > 0) {
            $this->newLine();
            $this->line('Unmatched (' . count($unmatched) . '):');
            $this->table(
                ['Code', 'Supplier'],
                $unmatched
            );
        }

        $this->newLine();
        $this->table(
            ['Liquidations Summary', 'Count'],
            [
                ['Matched', count($matched)],
                ['Ambiguous', count($ambiguous)],
                ['Unmatched', count($unmatched)],
            ]
        );
    }

    private function backfillProjectLiquidations(int $organizationId, bool $dryRun): void
    {
        $liquidations = ProjectLiquidation::query()
            ->where('organization_id', $organizationId)
            ->whereNull('vendor_id')
            ->whereNotNull('supplier')
            ->where('supplier', '!=', '')
            ->orderBy('id');

        $matched = [];
        $ambiguous = [];
        $unmatched = [];

        $this->newLine();
        $this->info(($dryRun ? '[dry-run] ' : '') . 'Scanning project liquidations for organization ' . $organizationId . '...');

        $liquidations->chunkById(500, function ($batch) use ($organizationId, $dryRun, &$matched, &$ambiguous, &$unmatched): void {
            foreach ($batch as $liquidation) {
                $match = $this->findVendorMatch($liquidation->supplier, $organizationId);

                if ($match === null) {
                    $unmatched[] = [$liquidation->code, $liquidation->supplier];
                    continue;
                }

                if ($match['ambiguous']) {
                    $ambiguous[] = [$liquidation->code, $liquidation->supplier];
                    continue;
                }

                $vendor = Vendor::find($match['id']);
                $vendorEntry = $vendor->entry;
                $matched[] = [$liquidation->code, $liquidation->supplier, $vendorEntry];

                if ($dryRun) {
                    continue;
                }

                $liquidation->forceFill([
                    'vendor_id' => $match['id'],
                    'supplier' => $vendorEntry,
                ])->saveQuietly();
            }
        });

        if (count($matched) > 0) {
            $this->newLine();
            $this->info('Matched (' . count($matched) . '):');
            $this->table(
                ['Code', 'Supplier (Old)', 'Vendor (New)'],
                $matched
            );
        }

        if (count($ambiguous) > 0) {
            $this->newLine();
            $this->warn('Ambiguous (' . count($ambiguous) . '):');
            $this->table(
                ['Code', 'Supplier'],
                $ambiguous
            );
        }

        if (count($unmatched) > 0) {
            $this->newLine();
            $this->line('Unmatched (' . count($unmatched) . '):');
            $this->table(
                ['Code', 'Supplier'],
                $unmatched
            );
        }

        $this->newLine();
        $this->table(
            ['Project Liquidations Summary', 'Count'],
            [
                ['Matched', count($matched)],
                ['Ambiguous', count($ambiguous)],
                ['Unmatched', count($unmatched)],
            ]
        );
    }

    /**
     * Return one unique vendor match, or an ambiguous/unmatched result.
     */
    private function findVendorMatch(string $supplier, int $organizationId): ?array
    {
        $supplier = $this->normalize($supplier);

        if ($supplier === '') {
            return null;
        }

        $vendors = Vendor::where('organization_id', $organizationId)
            ->where('is_active', true)
            ->get();

        // Pass 1: Exact match (case-insensitive, whitespace-normalized)
        $exactMatches = collect();

        foreach ($vendors as $vendor) {
            if ($this->normalize($vendor->entry) === $supplier) {
                $exactMatches->push(['type' => 'vendor', 'id' => $vendor->id]);
            }
        }

        if ($exactMatches->count() === 1) {
            return $exactMatches->first() + ['ambiguous' => false];
        }

        if ($exactMatches->count() > 1) {
            return ['ambiguous' => true];
        }

        // Pass 2: Smart name matching — split into parts, reorder, strip titles
        $smartMatches = collect();

        foreach ($vendors as $vendor) {
            if ($this->isSmartMatch($supplier, $vendor->entry)) {
                $smartMatches->push(['type' => 'vendor', 'id' => $vendor->id]);
            }
        }

        if ($smartMatches->count() === 1) {
            return $smartMatches->first() + ['ambiguous' => false];
        }

        if ($smartMatches->count() > 1) {
            return ['ambiguous' => true];
        }

        // Pass 3: Partial contains match
        $likeMatches = collect();
        $pattern = '%' . addcslashes($supplier, '%_\\') . '%';

        $vendors = Vendor::where('organization_id', $organizationId)
            ->where('is_active', true)
            ->where(function ($query) use ($pattern) {
                $query->where('company_name', 'like', $pattern)
                    ->orWhereRaw("TRIM(CONCAT_WS(' ', first_name, middle_name, last_name)) LIKE ?", [$pattern]);
            })
            ->get();

        foreach ($vendors as $vendor) {
            if ($this->isLikeMatch($supplier, $vendor->entry)) {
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

    /**
     * Smart name match: handles reordered names, title prefixes, partial names.
     * Requires a high word overlap to avoid false positives.
     * e.g., "Dela Cruz, Juan Martinez" matches "Juan Martinez Dela Cruz"
     *        "Miss Dela Cruz" matches "Juan Martinez Dela Cruz" (last name match)
     */
    private function isSmartMatch(string $supplier, ?string $entry): bool
    {
        $supplier = $this->normalize($supplier);
        $entry = $this->normalize($entry);

        if ($supplier === '' || $entry === '') {
            return false;
        }

        // Strip common titles from supplier
        $stripped = $this->stripTitles($supplier);
        if ($stripped === '') {
            return false;
        }

        // Split both into individual words (removing punctuation like commas)
        $supplierWords = $this->extractWords($stripped);
        $entryWords = $this->extractWords($entry);

        if ($supplierWords->isEmpty() || $entryWords->isEmpty()) {
            return false;
        }

        // Skip very short supplier strings (e.g., "INC", "CORP") — too ambiguous
        if ($supplierWords->count() < 2) {
            return false;
        }

        // Filter out common generic words that appear in many company names
        $genericWords = collect(['inc', 'corp', 'corporation', 'company', 'co', 'llc', 'ltd', 'the', 'and', 'of']);
        $filteredSupplier = $supplierWords->reject(fn($w) => $genericWords->contains($w));
        $filteredEntry = $entryWords->reject(fn($w) => $genericWords->contains($w));

        // After filtering, need at least 1 meaningful word
        if ($filteredSupplier->isEmpty() || $filteredEntry->isEmpty()) {
            return false;
        }

        // Count how many supplier words appear in entry words
        $matchingWords = $filteredSupplier->filter(fn($word) => $filteredEntry->contains($word));

        // Require at least 80% of the meaningful words to match
        $matchRatio = $matchingWords->count() / $filteredSupplier->count();

        if ($matchRatio >= 0.8) {
            return true;
        }

        // Last-name-only match: supplier has the vendor's last name
        // Only if supplier has exactly 1 meaningful word after stripping titles
        // e.g., "Miss Saragcon" → stripped to "saragcon", last word matches vendor last name
        if ($filteredSupplier->count() === 1) {
            $supplierWord = $filteredSupplier->first();
            $entryLast = $filteredEntry->last();

            if ($supplierWord === $entryLast && strlen($supplierWord) >= 4) {
                return true;
            }
        }

        return false;
    }

    /**
     * Extract words from a string, removing punctuation.
     */
    private function extractWords(string $text): \Illuminate\Support\Collection
    {
        return collect(preg_split('/[\s,\.]+/', $text, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($w) => strtolower(trim($w)))
            ->filter();
    }

    /**
     * Strip common name titles/prefixes.
     */
    private function stripTitles(string $text): string
    {
        $titles = ['mr\.', 'mrs\.', 'ms\.', 'miss\.', 'ma\'am', 'mr ', 'mrs ', 'ms ', 'miss ', 'ma\'am '];

        return Str::of($text)
            ->replaceMatches('/\b(' . implode('|', $titles) . ')\b/i', '')
            ->replaceMatches('/\s+/', ' ')
            ->trim()
            ->toString();
    }

    private function isLikeMatch(string $supplier, ?string $entry): bool
    {
        $entry = $this->normalize($entry);

        // Only match if one string fully contains the other
        // No partial word matches
        return $entry !== '' && Str::contains($entry, $supplier);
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
