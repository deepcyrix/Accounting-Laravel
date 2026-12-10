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
        $outflowEntries = $this->dedupedOutflowEntries($entries);

        return [
            'sales' => $this->salesBreakdown($entries),
            'purchases' => $this->purchasesBreakdown($outflowEntries),
            'withheld' => $this->creditableVatWithheld($organizationId, $from, $to, $status),
            'meta' => [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'entry_count' => $entries->count(),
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
                $q->where('name', $status);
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
            // Only consider inflow-type documents for sales side
            if (! $this->isInflow($entry)) {
                continue;
            }

            $vatCategory = data_get($entry, 'journable.vat_category')
                ?? data_get($entry, 'vat_category');

            $amount = (float) ($entry->credit_amount ?? 0);

            if ($amount <= 0) {
                // fall back to lines if header amount not set
                $amount = (float) $entry->lines->sum('credit');
            }

            switch ($this->normalizeVatCategory($vatCategory)) {
                case 'zero_rated':
                    $buckets['zero_rated_sales'] += $amount;
                    break;
                case 'exempt':
                    $buckets['exempt_sales'] += $amount;
                    break;
                case 'vatable':
                default:
                    $buckets['vatable_sales'] += $amount;
                    break;
            }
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

            $vatCategory = data_get($entry, 'journable.vat_category') ?? data_get($entry, 'vat_category');
            $expenseType = data_get($entry, 'journable.expense_type') ?? data_get($entry, 'expense_type');
            $deductibility = data_get($entry, 'journable.deductibility') ?? data_get($entry, 'deductibility');

            $debit = (float) ($entry->debit_amount ?? 0);
            if ($debit <= 0) {
                $debit = (float) $entry->lines->sum('debit');
            }

            $inputTax = $this->inputTaxFromLines($entry);

            switch ($this->normalizeVatCategory($vatCategory)) {
                case 'importation':
                    $buckets['importations'] += $debit;
                    $buckets['importations_input_tax'] += $inputTax;
                    break;

                case 'services_non_resident':
                    $buckets['services_non_residents'] += $debit;
                    $buckets['services_non_residents_input_tax'] += $inputTax;
                    break;

                case 'domestic_goods':
                case 'domestic_services':
                    if ($deductibility === 'non_deductible') {
                        $buckets['domestic_no_input'] += $debit;
                    } elseif ($expenseType === 'capital_goods') {
                        $buckets['capital_goods_input_tax'] += $inputTax;
                    } else {
                        $buckets['domestic_purchases'] += $debit;
                        $buckets['domestic_purchases_input_tax'] += $inputTax;
                    }
                    break;

                case 'vat_exempt':
                    $buckets['vat_exempt_importations'] += $debit;
                    break;

                default:
                    // Non-deductible with no VAT → no input tax
                    if ($deductibility === 'non_deductible') {
                        $buckets['domestic_no_input'] += $debit;
                    }
                    break;
            }
        }

        return $buckets;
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
                    ->whereHas('latestStatus', fn ($s) => $s->where('name', $status))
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
}
