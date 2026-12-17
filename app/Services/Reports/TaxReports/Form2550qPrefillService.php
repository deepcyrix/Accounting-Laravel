<?php

namespace App\Services\Reports\TaxReports;

use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Form2550qPrefillService
{
    /**
     * Build the entire prefill payload for Form 2550Q.
     */
    public function build(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted'): array
    {
        $entries = $this->postedEntries($organizationId, $from, $to, $status);
        $partitioned = $this->partitionCompleteEntries($entries);
        $completeEntries = $partitioned['entries'];
        $incompleteRows = $partitioned['incomplete_rows'];
        $outflowEntries = $this->dedupedOutflowEntries($completeEntries);

        return [
            'sales' => $this->salesBreakdown($completeEntries),
            'purchases' => $this->purchasesBreakdown($outflowEntries),
            'withheld' => $this->creditableVatWithheld($organizationId, $from, $to, $status),
            'incomplete_rows' => $incompleteRows,
            'incomplete_count' => count($incompleteRows),
            'meta' => [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'entry_count' => $completeEntries->count(),
                'status' => $status,
            ],
        ];
    }

    /**
     * Pull journal entries whose latest status flag matches the given status.
     */
    protected function postedEntries(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted')
    {
        return JournalEntry::query()
            ->organizationWide($organizationId)
            ->whereBetween('journal_date', [$from->startOfDay(), $to->endOfDay()])
            ->whereHas('latestStatus', function ($q) use ($status) {
                $status === 'All'
                    ? $q->whereIn('name', ['Posted', 'For Posting'])
                    : $q->where('name', $status);
            })
            ->with(['lines.chartOfAccount', 'journable'])
            ->get();
    }

    protected function dedupedOutflowEntries(Collection $entries): Collection
    {
        $allowedTypes = $this->allowedOutflowTypes();
        $direct = $entries->filter(function ($entry) use ($allowedTypes) {
            $type = $entry->journable_type;

            return in_array($type, $allowedTypes, true) && class_basename($type) !== 'PaymentRequest';
        });

        $countedVoucherKeys = [];
        foreach ($direct as $entry) {
            if ($entry->journable) {
                $countedVoucherKeys[$this->voucherKey($entry->journable)] = true;
            }
        }

        $paymentRequests = $entries->filter(fn ($entry) => class_basename($entry->journable_type ?? '') === 'PaymentRequest');

        $dedupedPrs = $paymentRequests->filter(function ($entry) use (&$countedVoucherKeys) {
            $pr = $entry->journable;
            if (! $pr) {
                return false;
            }

            $childVouchers = $this->vouchersFromPaymentRequest($pr);
            if ($childVouchers->isEmpty()) {
                return true;
            }

            $alreadyCounted = $childVouchers->filter(fn ($voucher) => isset($countedVoucherKeys[$this->voucherKey($voucher)]));
            if ($alreadyCounted->count() === $childVouchers->count()) {
                return false;
            }

            foreach ($childVouchers as $voucher) {
                $countedVoucherKeys[$this->voucherKey($voucher)] = true;
            }

            return true;
        });

        return $direct->concat($dedupedPrs)->values();
    }

    protected function allowedOutflowTypes(): array
    {
        return [
            CashVoucher::class,
            CheckVoucher::class,
            TelexVoucher::class,
            PettyCashVoucher::class,
            Voucher::class,
            PaymentRequest::class,
        ];
    }

    protected function vouchersFromPaymentRequest(object $paymentRequest): Collection
    {
        $paymentRequest->loadMissing([
            'checkVouchers',
            'cashVouchers',
            'pettyCashVouchers',
            'telexVouchers',
            'disbursementVouchers',
        ]);

        return collect()
            ->merge($paymentRequest->checkVouchers)
            ->merge($paymentRequest->cashVouchers)
            ->merge($paymentRequest->pettyCashVouchers)
            ->merge($paymentRequest->telexVouchers)
            ->merge($paymentRequest->disbursementVouchers)
            ->values();
    }

    protected function voucherKey(object $voucher): string
    {
        return class_basename($voucher).':'.$voucher->getKey();
    }

    /* =========================================================
     * SALES SIDE (Output Tax)
     * ========================================================= */
    protected function salesBreakdown($entries): array
    {
        $buckets = [
            'vatable_sales' => 0.0,
            'zero_rated_sales' => 0.0,
            'exempt_sales' => 0.0,
        ];

        foreach ($entries as $entry) {
            if (! $this->isInflow($entry)) {
                continue;
            }

            $invoice = $entry->journable;
            if (! $invoice) {
                continue;
            }

            $buckets['vatable_sales'] += (float) ($invoice->vatable ?? 0);
            $buckets['zero_rated_sales'] += (float) ($invoice->vatz ?? 0);
            $buckets['exempt_sales'] += (float) ($invoice->vatx ?? 0);
        }

        return $buckets;
    }

    /* =========================================================
     * PURCHASES SIDE (Input Tax)
     * ========================================================= */
    protected function purchasesBreakdown($entries): array
    {
        $buckets = [
            'domestic_purchases' => 0.0,
            'domestic_purchases_input_tax' => 0.0,
            'services_non_residents' => 0.0,
            'services_non_residents_input_tax' => 0.0,
            'importations' => 0.0,
            'importations_input_tax' => 0.0,
            'domestic_no_input' => 0.0,
            'vat_exempt_importations' => 0.0,
            'capital_goods_input_tax' => 0.0,
        ];

        foreach ($entries as $entry) {
            if (! $this->isOutflow($entry)) {
                continue;
            }

            $source = $entry->journable;
            if (! $source) {
                continue;
            }

            $documents = $source instanceof PaymentRequest
                ? $this->vouchersFromPaymentRequest($source)
                : collect([$source]);

            foreach ($documents as $document) {
                $this->addPurchaseDocumentToBuckets($buckets, $entry, $document);
            }
        }

        return $buckets;
    }

    protected function addPurchaseDocumentToBuckets(array &$buckets, JournalEntry $entry, object $document): void
    {
        $vatCategory = data_get($document, 'vat_category')
            ?? data_get($entry, 'journable.vat_category')
            ?? data_get($entry, 'vat_category');
        $expenseType = data_get($document, 'expense_type')
            ?? data_get($entry, 'journable.expense_type')
            ?? data_get($entry, 'expense_type');
        $deductibility = data_get($document, 'deductibility')
            ?? data_get($entry, 'journable.deductibility')
            ?? data_get($entry, 'deductibility');

        $vatable = (float) ($document->vatable ?? 0);
        $exempt = (float) ($document->vatx ?? 0);
        $zeroRated = (float) ($document->vatz ?? 0);
        $nonVat = (float) ($document->non_vat ?? 0);
        $inputTax = (float) ($document->vat ?? 0);
        $netPurchase = (float) ($document->total_vat_ex ?? 0);
        if ($netPurchase === 0.0) {
            $netPurchase = $vatable + $exempt + $zeroRated + $nonVat;
        }

        switch ($this->normalizeVatCategory($vatCategory)) {
            case 'importation':
                $buckets['importations'] += $vatable > 0 ? $vatable : $netPurchase;
                $buckets['importations_input_tax'] += $inputTax;
                break;

            case 'services_non_resident':
                $buckets['services_non_residents'] += $vatable > 0 ? $vatable : $netPurchase;
                $buckets['services_non_residents_input_tax'] += $inputTax;
                break;

            case 'domestic_goods':
            case 'domestic_services':
                if ($deductibility === 'non_deductible') {
                    $buckets['domestic_no_input'] += $netPurchase;
                } elseif ($expenseType === 'capital_goods') {
                    $buckets['capital_goods_input_tax'] += $inputTax;
                } else {
                    $buckets['domestic_purchases'] += $vatable > 0 ? $vatable : $netPurchase;
                    $buckets['domestic_purchases_input_tax'] += $inputTax;
                }
                break;

            case 'vat_exempt':
                $buckets['vat_exempt_importations'] += $exempt > 0 ? $exempt : $netPurchase;
                $buckets['domestic_no_input'] += $nonVat;
                break;

            default:
                if ($deductibility === 'non_deductible') {
                    $buckets['domestic_no_input'] += $netPurchase;
                } elseif ($vatable > 0 || $inputTax > 0) {
                    $buckets['domestic_purchases'] += $vatable > 0 ? $vatable : $netPurchase;
                    $buckets['domestic_purchases_input_tax'] += $inputTax;
                } elseif ($exempt > 0) {
                    $buckets['vat_exempt_importations'] += $exempt;
                } else {
                    $buckets['domestic_no_input'] += $netPurchase;
                }
                break;
        }
    }

    /* =========================================================
     * CREDITABLE VAT WITHHELD (Schedule 3)
     * ========================================================= */
    protected function creditableVatWithheld(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted'): float
    {
        // Assumes lines pointing at an "Input VAT" chart-of-account of type
        // "Creditable Withholding VAT" (or the label contains "Creditable").
        // Adjust the label match if your chart-of-accounts differs.
        return (float) JournalEntryLine::query()
            ->where('organization_id', $organizationId)
            ->whereHas('journalEntry', function ($q) use ($from, $to, $status) {
                $q->whereBetween('journal_date', [$from->startOfDay(), $to->endOfDay()])
                    ->whereHas('latestStatus', fn ($s) => $status === 'All' ? $s->whereIn('name', ['Posted', 'For Posting']) : $s->where('name', $status))
                    ->whereIn('journable_type', $this->allowedOutflowTypes());
            })
            ->whereHas('chartOfAccount', function ($q) {
                $q->where('label_name', 'like', '%creditable%')
                    ->orWhere('label_name', 'like', '%withholding%');
            })
            ->sum('debit');
    }

    /* =========================================================
     * Helpers
     * ========================================================= */
    protected function isInflow(JournalEntry $entry): bool
    {
        $type = class_basename($entry->journable_type ?? '');

        return in_array($type, [
            'Invoice', 'AcknowledgementReceipt', 'OtherInflow',
            'OtherInflowPeriod', 'SalesOrder',
        ], true);
    }

    protected function isOutflow(JournalEntry $entry): bool
    {
        $type = class_basename($entry->journable_type ?? '');

        return in_array($type, [
            'PaymentRequest', 'CashVoucher', 'CheckVoucher', 'PettyCashVoucher',
            'TelexVoucher', 'Voucher', 'BudgetAllocation', 'BudgetAllocationPeriod',
            'CashAdvance', 'ProjectCashAdvance',
        ], true);
    }

    /**
     * Normalize the many possible vat_category values into 4 buckets:
     * vatable | zero_rated | exempt | importation | services_non_resident
     *            | domestic_goods | domestic_services | non_deductible | other
     */
    protected function normalizeVatCategory(?string $raw): string
    {
        $raw = strtolower(trim((string) $raw));

        if ($raw === '') {
            return 'vatable';
        }

        if (str_contains($raw, 'zero')) {
            return 'zero_rated';
        }
        if (str_contains($raw, 'exempt')) {
            return 'exempt';
        }
        if (str_contains($raw, 'import')) {
            return 'importation';
        }
        if (str_contains($raw, 'non-resident') || str_contains($raw, 'nonresident')) {
            return 'services_non_resident';
        }
        if (str_contains($raw, 'not_qualified') || str_contains($raw, 'non_deductible')) {
            return 'non_deductible';
        }
        if (str_contains($raw, 'service')) {
            return 'domestic_services';
        }
        if (str_contains($raw, 'goods') || str_contains($raw, 'purchase')) {
            return 'domestic_goods';
        }

        return 'vatable';
    }

    /**
     * Compute input VAT on a JE by summing debit lines that hit a
     * VAT-Input chart of account. Falls back to 12% of the base if not found.
     */
    protected function inputTaxFromLines(JournalEntry $entry): float
    {
        $fromAccounts = (float) $entry->lines
            ->filter(fn ($line) => $this->isInputVatAccount($line))
            ->sum('debit');

        if ($fromAccounts > 0) {
            return $fromAccounts;
        }

        // Fallback: assume the JE base excludes VAT → 12% input tax
        $base = (float) ($entry->debit_amount ?? $entry->lines->sum('debit'));

        return round($base * 0.12, 2);
    }

    protected function isInputVatAccount(JournalEntryLine $line): bool
    {
        $label = strtolower((string) data_get($line, 'chartOfAccount.label_name', ''));

        return str_contains($label, 'input vat')
            || str_contains($label, 'input tax')
            || str_contains($label, 'vat input');
    }

    protected function partitionCompleteEntries(Collection $entries): array
    {
        $complete = collect();
        $incomplete = [];
        $sequence = 1;

        foreach ($entries as $entry) {
            $party = $this->partyFromEntry($entry);
            $missing = $this->missingPartyFields($party);

            if (empty($missing)) {
                $complete->push($entry);

                continue;
            }

            $incomplete[] = [
                'taxable_month' => optional($entry->journal_date)->format('M j') ?? '',
                'sequence_no' => $sequence++,
                'tin' => $this->partyTin($party),
                'company_name' => $this->partyCompanyName($party),
                'last_name' => trim((string) data_get($party, 'last_name', '')),
                'first_name' => trim((string) data_get($party, 'first_name', '')),
                'middle_name' => trim((string) data_get($party, 'middle_name', '')),
                'address' => $this->partyAddress($party),
                'missing_fields' => $missing,
                'party_id' => $party?->id,
                'party_code' => $party?->code,
                'party_type' => $this->isInflow($entry) ? 'customer' : 'vendor',
            ];
        }

        return [
            'entries' => $complete->values(),
            'incomplete_rows' => array_values($incomplete),
        ];
    }

    protected function partyFromEntry(JournalEntry $entry)
    {
        $journable = $entry->journable;
        if (! $journable) {
            return null;
        }

        if (method_exists($journable, 'customer')) {
            $journable->loadMissing('customer.addresses');

            return $journable->customer;
        }

        if (method_exists($journable, 'payee')) {
            $journable->loadMissing('payee.addresses');

            return $journable->payee;
        }

        return null;
    }

    protected function partyTin($party): string
    {
        return trim((string) ($party?->tin ?? ''));
    }

    protected function partyAddress($party): string
    {
        if (! $party) {
            return '';
        }

        $party->loadMissing('addresses');
        $address = $party->addresses->firstWhere('type', 'primary')
            ?? $party->addresses->firstWhere('is_active', true)
            ?? $party->addresses->first();

        return trim((string) ($address?->entry_display_for_form ?? ''));
    }

    protected function partyCompanyName($party): string
    {
        return trim((string) ($party?->company_name ?? ''));
    }

    protected function missingPartyFields($party): array
    {
        $missing = [];

        if ($this->partyTin($party) === '') {
            $missing[] = 'TIN';
        }

        if ($this->partyAddress($party) === '') {
            $missing[] = 'Address';
        }

        return $missing;
    }
}
