<?php

namespace App\Services\Reports;

use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Outflows\PaymentRequest;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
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

    public function sales(int $organizationId, Carbon $month): Collection
    {
        $monthStart = $month->copy()->startOfMonth();
        $monthEnd = $month->copy()->endOfMonth();

        return Invoice::query()
            ->where('organization_id', $organizationId)
            ->whereBetween('inv_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->with(['customer.addresses'])
            ->orderBy('inv_date')
            ->orderBy('id')
            ->get()
            ->values()
            ->map(function ($invoice, int $index) use ($monthEnd): array {
                $customer = $invoice->customer;
                $address = $customer?->addresses->firstWhere('type', 'primary')
                    ?? $customer?->addresses->firstWhere('is_active', true)
                    ?? $customer?->addresses->first();

                return [
                    'taxable_month' => $monthEnd->format('M d, Y'),
                    'sequence_no' => $index + 1,
                    'tin' => $customer?->tin ?? '',
                    ...$this->partyNameColumns($customer),
                    'address' => $address?->entry_display_for_form ?? '',
                    'gross_sales' => (float) $invoice->subtotal_sales,
                    'taxable_sales' => (float) $invoice->vatable,
                    'exempt_sales' => (float) $invoice->vatx,
                    'zero_rated_sales' => (float) $invoice->vatz,
                    'output_tax' => (float) $invoice->vat,
                    'tax_rate' => 12,
                ];
            });
    }

    public function purchases(int $organizationId, Carbon $month): Collection
    {
        $monthStart = $month->copy()->startOfMonth()->toDateString();
        $monthEnd = $month->copy()->endOfMonth()->toDateString();
        $taxableMonth = $month->copy()->endOfMonth()->format('M d, Y');

        $voucherRelations = collect(self::VOUCHER_RELATIONS)
            ->mapWithKeys(fn (string $relation) => [
                $relation => function (Relation $query) use ($organizationId, $monthStart, $monthEnd): void {
                    $query->whereRaw(
                        'COALESCE(invoice_date, date) BETWEEN ? AND ?',
                        [$monthStart, $monthEnd]
                    )
                        ->where('organization_id', $organizationId)
                        ->with(['journalEntries', 'payee.addresses']);
                },
            ])
            ->all();

        $requests = PaymentRequest::query()
            ->where('organization_id', $organizationId)
            ->where(function (Builder $query) use ($organizationId, $monthStart, $monthEnd): void {
                foreach (self::VOUCHER_RELATIONS as $relation) {
                    $query->orWhereHas($relation, function (Builder $voucherQuery) use ($organizationId, $monthStart, $monthEnd): void {
                        $voucherQuery->whereRaw(
                            'COALESCE(invoice_date, date) BETWEEN ? AND ?',
                            [$monthStart, $monthEnd]
                        )->where('organization_id', $organizationId);
                    });
                }
            })
            ->with(array_merge(['payee.addresses'], $voucherRelations))
            ->orderBy('id')
            ->get();

        return $requests
            ->map(function ($request): ?array {
                $vouchers = collect(self::VOUCHER_RELATIONS)
                    ->flatMap(fn (string $relation) => $request->{$relation});

                if ($vouchers->isEmpty()) {
                    return null;
                }

                $totals = [
                    'total_purchase' => 0.0,
                    'gross_taxable_purchase' => 0.0,
                    'exempt_purchase' => 0.0,
                    'zero_rated_purchase' => 0.0,
                    'purchase_of_service' => 0.0,
                    'purchase_of_capital_goods' => 0.0,
                    'purchase_of_other_capital_goods' => 0.0,
                    'input_tax' => 0.0,
                ];

                foreach ($vouchers as $voucher) {
                    $voucherTotal = (float) ($voucher->total_amt ?? 0);
                    $allocatedAmount = (float) ($voucher->pivot?->amount ?? $voucherTotal);
                    $allocationRatio = $voucherTotal > 0
                        ? $allocatedAmount / $voucherTotal
                        : 0;

                    $taxablePurchase = (float) $voucher->vatable * $allocationRatio;
                    $exemptPurchase = (float) $voucher->vatx * $allocationRatio;
                    $zeroRatedPurchase = (float) $voucher->vatz * $allocationRatio;
                    $nonVatPurchase = (float) $voucher->non_vat * $allocationRatio;
                    $netPurchase = (float) $voucher->total_vat_ex * $allocationRatio;

                    if ($netPurchase === 0.0) {
                        $netPurchase = $taxablePurchase + $exemptPurchase + $zeroRatedPurchase + $nonVatPurchase;
                    }

                    $totals['total_purchase'] += $netPurchase;
                    $totals['gross_taxable_purchase'] += $taxablePurchase;
                    $totals['exempt_purchase'] += $exemptPurchase;
                    $totals['zero_rated_purchase'] += $zeroRatedPurchase;
                    $totals['input_tax'] += (float) $voucher->vat * $allocationRatio;

                    $journalEntry = $voucher->journalEntries->first();
                    $vatCategory = strtolower((string) $journalEntry?->vat_category);
                    $expenseType = strtolower((string) $journalEntry?->expense_type);

                    if (str_contains($vatCategory, 'service') || str_contains($expenseType, 'service')) {
                        $totals['purchase_of_service'] += $taxablePurchase;
                    } elseif (
                        str_contains($expenseType, 'capital')
                        || \in_array($expenseType, ['cge', 'cgne'], true)
                    ) {
                        $totals['purchase_of_capital_goods'] += $taxablePurchase;
                    } else {
                        $totals['purchase_of_other_capital_goods'] += $taxablePurchase;
                    }
                }

                $vendor = $request->payee ?? $vouchers->first()?->payee;
                $address = $vendor?->addresses->firstWhere('type', 'primary')
                    ?? $vendor?->addresses->firstWhere('is_active', true)
                    ?? $vendor?->addresses->first();

                return [
                    'tin' => $vendor?->tin ?? '',
                    ...$this->partyNameColumns($vendor),
                    'address' => $address?->entry_display_for_form ?? '',
                ] + $totals;
            })
            ->filter()
            ->values()
            ->map(fn (array $row, int $index): array => [
                'taxable_month' => $taxableMonth,
                'sequence_no' => $index + 1,
                ...$row,
                'tax_rate' => 12,
            ]);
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
