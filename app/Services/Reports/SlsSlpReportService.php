<?php

namespace App\Services\Reports;

use App\Models\Core\JournalEntry;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SlsSlpReportService
{
    private const VOUCHER_RELATIONS = [
        'cashVouchers',
        'checkVouchers',
        'pettyCashVouchers',
        'telexVouchers',
        'disbursementVouchers',
    ];

    public function partitionCompleteEntries(Collection $rows): array
    {
        $completeRows = $rows
            ->filter(fn (array $row): bool => $this->missingFields($row) === [])
            ->values();
        $incompleteRows = $rows
            ->reject(fn (array $row): bool => $this->missingFields($row) === [])
            ->map(fn (array $row): array => [
                ...$row,
                'missing_fields' => $this->missingFields($row),
            ])
            ->values();

        return [
            'rows' => $completeRows,
            'incomplete_rows' => $incompleteRows,
            'incomplete_count' => $incompleteRows->count(),
        ];
    }

    public function sales(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted'): Collection
    {
        $from = $from->copy()->startOfDay();
        $to = $to->copy()->endOfDay();

        $entries = JournalEntry::query()
            ->where('organization_id', $organizationId)
            ->whereBetween('journal_date', [$from, $to])
            ->whereHas('latestStatus', fn ($q) => $status === 'All' ? $q->whereIn('name', ['Posted', 'For Posting']) : $q->where('name', $status))
            ->where('journable_type', Invoice::class)
            ->with(['journable.customer.addresses'])
            ->orderBy('journal_date')
            ->orderBy('id')
            ->get()
            ->unique(fn ($entry) => $entry->journable_type.':'.$entry->journable_id)
            ->values();

        return $entries->values()->map(function ($entry, int $index): array {
            $invoice = $entry->journable;
            $customer = $invoice?->customer;
            $address = $customer?->addresses->firstWhere('type', 'primary')
                ?? $customer?->addresses->firstWhere('is_active', true)
                ?? $customer?->addresses->first();

            $taxableDate = $entry->journal_date ? Carbon::parse($entry->journal_date) : null;

            return [
                'taxable_month' => $taxableDate ? $taxableDate->copy()->endOfMonth()->format('M j') : '',
                'sequence_no' => $index + 1,
                'tin' => $customer?->tin ?? '',
                ...$this->partyNameColumns($customer),
                'address' => $address?->entry_display_for_form ?? '',
                'gross_sales' => (float) ($invoice?->subtotal_sales ?? 0),
                'taxable_sales' => (float) ($invoice?->vatable ?? 0),
                'exempt_sales' => (float) ($invoice?->vatx ?? 0),
                'zero_rated_sales' => (float) ($invoice?->vatz ?? 0),
                'output_tax' => (float) ($invoice?->vat ?? 0),
                'tax_rate' => 12,
                'customer_id' => $customer?->id,
                'customer_code' => $customer?->code,
            ];
        });
    }

    public function purchases(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted'): Collection
    {
        $from = $from->copy()->startOfDay();
        $to = $to->copy()->endOfDay();

        $entries = JournalEntry::query()
            ->where('organization_id', $organizationId)
            ->whereBetween('journal_date', [$from, $to])
            ->whereHas('latestStatus', fn ($q) => $status === 'All' ? $q->whereIn('name', ['Posted', 'For Posting']) : $q->where('name', $status))
            ->whereIn('journable_type', $this->allowedOutflowTypes())
            ->with(['journable.journalEntries', 'journable.payee.addresses'])
            ->orderBy('journal_date')
            ->orderBy('id')
            ->get();

        $sources = $this->dedupedOutflowSources($entries);

        $rows = collect();
        $sequence = 1;

        foreach ($sources as $source) {
            if ($source instanceof PaymentRequest) {
                $row = $this->purchaseRowFromPaymentRequest($source);
            } else {
                $row = $this->purchaseRowFromVoucher($source);
            }

            if ($row === null) {
                continue;
            }

            $taxableDate = $this->sourceTaxableDate($source);

            $rows->push([
                'taxable_month' => $taxableDate ? $taxableDate->copy()->endOfMonth()->format('M j') : '',
                'sequence_no' => $sequence++,
                ...$row,
                'tax_rate' => 12,
            ]);
        }

        return $rows->values();
    }

    protected function dedupedOutflowSources(Collection $entries): Collection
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

        return $direct
            ->map(fn ($entry) => $entry->journable)
            ->filter()
            ->concat($dedupedPrs->map(fn ($entry) => $entry->journable)->filter())
            ->unique(fn ($model) => $this->voucherKey($model))
            ->values();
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
            'checkVouchers.journalEntries',
            'checkVouchers.payee.addresses',
            'cashVouchers.journalEntries',
            'cashVouchers.payee.addresses',
            'pettyCashVouchers.journalEntries',
            'pettyCashVouchers.payee.addresses',
            'telexVouchers.journalEntries',
            'telexVouchers.payee.addresses',
            'disbursementVouchers.journalEntries',
            'disbursementVouchers.payee.addresses',
            'payee.addresses',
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

    protected function sourceTaxableDate(object $source): ?Carbon
    {
        $date = $source->invoice_date ?? $source->date ?? $source->journal_date ?? null;
        if (! $date) {
            return null;
        }

        return $date instanceof Carbon ? $date->copy() : Carbon::parse($date);
    }

    protected function purchaseRowFromPaymentRequest(PaymentRequest $request): ?array
    {
        $vouchers = $this->vouchersFromPaymentRequest($request);

        if ($vouchers->isEmpty()) {
            return null;
        }

        $totals = $this->emptyPurchaseTotals();

        foreach ($vouchers as $voucher) {
            $voucherTotal = (float) ($voucher->total_amt ?? 0);
            $allocatedAmount = (float) ($voucher->pivot?->amount ?? $voucherTotal);
            $allocationRatio = $voucherTotal > 0 ? $allocatedAmount / $voucherTotal : 0;
            $this->addVoucherTotals($totals, $voucher, $allocationRatio);
        }

        $vendor = $request->payee ?? $vouchers->first()?->payee;
        $address = $vendor?->addresses->firstWhere('type', 'primary')
            ?? $vendor?->addresses->firstWhere('is_active', true)
            ?? $vendor?->addresses->first();

        return [
            'tin' => $vendor?->tin ?? '',
            ...$this->partyNameColumns($vendor),
            'address' => $address?->entry_display_for_form ?? '',
            'vendor_id' => $vendor?->id,
            'vendor_code' => $vendor?->code,
        ] + $totals;
    }

    protected function purchaseRowFromVoucher(object $voucher): ?array
    {
        $voucher->loadMissing(['journalEntries', 'payee.addresses']);

        $totals = $this->emptyPurchaseTotals();
        $this->addVoucherTotals($totals, $voucher, 1.0);

        $vendor = $voucher->payee;
        $address = $vendor?->addresses->firstWhere('type', 'primary')
            ?? $vendor?->addresses->firstWhere('is_active', true)
            ?? $vendor?->addresses->first();

        return [
            'tin' => $vendor?->tin ?? '',
            ...$this->partyNameColumns($vendor),
            'address' => $address?->entry_display_for_form ?? '',
            'vendor_id' => $vendor?->id,
            'vendor_code' => $vendor?->code,
        ] + $totals;
    }

    protected function addVoucherTotals(array &$totals, object $voucher, float $allocationRatio): void
    {
        $taxablePurchase = (float) ($voucher->vatable ?? 0) * $allocationRatio;
        $exemptPurchase = (float) ($voucher->vatx ?? 0) * $allocationRatio;
        $zeroRatedPurchase = (float) ($voucher->vatz ?? 0) * $allocationRatio;
        $nonVatPurchase = (float) ($voucher->non_vat ?? 0) * $allocationRatio;
        $netPurchase = (float) ($voucher->total_vat_ex ?? 0) * $allocationRatio;

        if ($netPurchase === 0.0) {
            $netPurchase = $taxablePurchase + $exemptPurchase + $zeroRatedPurchase + $nonVatPurchase;
        }

        $totals['total_purchase'] += $netPurchase;
        $totals['gross_taxable_purchase'] += $taxablePurchase;
        $totals['exempt_purchase'] += $exemptPurchase;
        $totals['zero_rated_purchase'] += $zeroRatedPurchase;
        $totals['input_tax'] += (float) ($voucher->vat ?? 0) * $allocationRatio;

        $journalEntry = $voucher->journalEntries->first();
        $vatCategory = strtolower((string) ($journalEntry?->vat_category ?? ''));
        $expenseType = strtolower((string) ($journalEntry?->expense_type ?? ''));

        if (str_contains($vatCategory, 'service') || str_contains($expenseType, 'service')) {
            $totals['purchase_of_service'] += $taxablePurchase;
        } elseif (str_contains($expenseType, 'capital') || in_array($expenseType, ['cge', 'cgne'], true)) {
            $totals['purchase_of_capital_goods'] += $taxablePurchase;
        } else {
            $totals['purchase_of_other_capital_goods'] += $taxablePurchase;
        }
    }

    protected function emptyPurchaseTotals(): array
    {
        return [
            'total_purchase' => 0.0,
            'gross_taxable_purchase' => 0.0,
            'exempt_purchase' => 0.0,
            'zero_rated_purchase' => 0.0,
            'purchase_of_service' => 0.0,
            'purchase_of_capital_goods' => 0.0,
            'purchase_of_other_capital_goods' => 0.0,
            'input_tax' => 0.0,
        ];
    }

    private function partyNameColumns(Customer|Vendor|null $party): array
    {
        $companyName = trim((string) ($party?->company_name ?? ''));

        if ($companyName !== '') {
            return [
                'company_name' => $companyName,
                'last_name' => '',
                'first_name' => '',
                'middle_name' => '',
            ];
        }

        return [
            'company_name' => '',
            'last_name' => trim((string) data_get($party, 'last_name', '')),
            'first_name' => trim((string) data_get($party, 'first_name', '')),
            'middle_name' => trim((string) data_get($party, 'middle_name', '')),
        ];
    }

    private function missingFields(array $row): array
    {
        $missingFields = [];

        if (trim((string) ($row['tin'] ?? '')) === '') {
            $missingFields[] = 'TIN';
        }

        if (trim((string) ($row['address'] ?? '')) === '') {
            $missingFields[] = 'Address';
        }

        return $missingFields;
    }
}
