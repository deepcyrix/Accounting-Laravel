<?php

namespace App\Services\Reports\TaxReports;

use App\Models\Core\JournalEntry;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Form1601eqPrefillService
{
    /**
     * Build prefill payload for Form 1601-EQ (Quarterly Remittance Return
     * of Creditable Income Taxes Withheld - Expanded).
     */
    public function build(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted'): array
    {
        $entries = $this->postedEntries($organizationId, $from, $to, $status);

        $atcRows = $this->atcRows($entries);

        $totalTaxesWithheld = round(collect($atcRows)->sum('tax_withheld'), 2);

        $remittances = $this->monthlyRemittances($entries, $from, $to);

        return [
            'atc_rows' => $atcRows,
            'totals' => [
                'total_taxes_withheld' => $totalTaxesWithheld,
                'remittance_1st_month' => $remittances['first'],
                'remittance_2nd_month' => $remittances['second'],
                'remittance_3rd_month' => $remittances['third'],
                'tax_remitted_previously' => 0.0,
                'over_remittance_previous_quarter' => 0.0,
                'other_payments_made' => 0.0,
                'total_remittances_made' => round($remittances['first'] + $remittances['second'] + $remittances['third'], 2),
                'tax_still_due' => round($totalTaxesWithheld - ($remittances['first'] + $remittances['second'] + $remittances['third']), 2),
                'surcharge' => 0.0,
                'interest' => 0.0,
                'compromise' => 0.0,
                'total_penalties' => 0.0,
                'total_amount_still_due' => round($totalTaxesWithheld - ($remittances['first'] + $remittances['second'] + $remittances['third']), 2),
            ],
            'meta' => [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'entry_count' => $entries->count(),
                'status' => $status,
            ],
        ];
    }

    protected function postedEntries(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted'): Collection
    {
        return JournalEntry::query()
            ->organizationWide($organizationId)
            ->whereBetween('journal_date', [$from->startOfDay(), $to->endOfDay()])
            ->whereHas('latestStatus', function ($q) use ($status) {
                $q->where('name', $status);
            })
            ->whereIn('journable_type', $this->allowedJournableTypes())
            ->with(['journable'])
            ->get();
    }

    protected function allowedJournableTypes(): array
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

    /**
     * Group EWT item lines by ATC (tax code) for the quarter.
     */
    protected function atcRows(Collection $entries): array
    {
        $grouped = [];
        $countedVoucherKeys = [];

        [$directEntries, $paymentRequestEntries] = $entries->partition(function ($entry) {
            return class_basename($entry->journable_type ?? '') !== 'PaymentRequest';
        });

        foreach ($directEntries as $entry) {
            $journable = $entry->journable;

            if (! $journable) {
                continue;
            }

            $countedVoucherKeys[$this->voucherKey($journable)] = true;
            $this->mergeItemsIntoAtcRows($grouped, $this->itemsForJournable($journable));
        }

        foreach ($paymentRequestEntries as $entry) {
            $journable = $entry->journable;

            if (! $journable) {
                continue;
            }

            foreach ($this->vouchersFromPaymentRequest($journable, $countedVoucherKeys) as $voucher) {
                $countedVoucherKeys[$this->voucherKey($voucher)] = true;
                $this->mergeItemsIntoAtcRows($grouped, $this->itemsForJournable($voucher));
            }
        }

        $rows = array_values(array_map(function (array $row) {
            $row['tax_base'] = round($row['tax_base'], 2);
            $row['tax_withheld'] = round($row['tax_withheld'], 2);
            unset($row['_decimal_rate']);

            return $row;
        }, $grouped));

        usort($rows, fn ($a, $b) => strcmp($a['atc'], $b['atc']));

        return $rows;
    }

    protected function mergeItemsIntoAtcRows(array &$grouped, Collection $items): void
    {
        foreach ($items as $item) {
            $taxCode = $item->taxCode;

            if (! $taxCode) {
                continue;
            }

            $key = (string) $taxCode->id;

            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'atc' => $taxCode->code ?? '',
                    'tax_rate' => $this->formatRate($taxCode->rate ?? null, $taxCode->decimal_rate ?? null),
                    'tax_base' => 0.0,
                    'tax_withheld' => 0.0,
                    'description' => $taxCode->description ?? '',
                    '_decimal_rate' => (float) ($taxCode->decimal_rate ?? 0),
                ];
            }

            $grouped[$key]['tax_base'] += (float) ($item->ewt_taxable_base ?? 0);
            $grouped[$key]['tax_withheld'] += (float) ($item->ewt_amount ?? 0);
        }
    }

    /**
     * Resolve EWT-bearing items from a supported voucher journable.
     */
    protected function itemsForJournable(object $journable): Collection
    {
        $type = class_basename($journable);

        $relation = match ($type) {
            'CheckVoucher' => 'checkItems',
            'CashVoucher' => 'cashItems',
            'PettyCashVoucher' => 'pettyCashItems',
            'TelexVoucher' => 'telexItems',
            'Voucher' => 'voucherItems',
            default => null,
        };

        if ($relation === null) {
            return collect();
        }

        if (! $journable->relationLoaded($relation)) {
            $journable->load([$relation.'.taxCode']);
        }

        return $journable->{$relation}->filter(function ($item) {
            if (empty($item->tax_code_id)) {
                return false;
            }

            return (float) ($item->ewt_amount ?? 0) != 0.0
                || (float) ($item->ewt_taxable_base ?? 0) != 0.0;
        });
    }

    protected function vouchersFromPaymentRequest(object $paymentRequest, array $countedVoucherKeys): Collection
    {
        $paymentRequest->loadMissing([
            'checkVouchers.checkItems.taxCode',
            'cashVouchers.cashItems.taxCode',
            'pettyCashVouchers.pettyCashItems.taxCode',
            'telexVouchers.telexItems.taxCode',
            'disbursementVouchers.voucherItems.taxCode',
        ]);

        return collect()
            ->merge($paymentRequest->checkVouchers)
            ->merge($paymentRequest->cashVouchers)
            ->merge($paymentRequest->pettyCashVouchers)
            ->merge($paymentRequest->telexVouchers)
            ->merge($paymentRequest->disbursementVouchers)
            ->filter(fn ($voucher) => ! isset($countedVoucherKeys[$this->voucherKey($voucher)]))
            ->values();
    }

    protected function voucherKey(object $voucher): string
    {
        return class_basename($voucher).':'.$voucher->getKey();
    }

    /**
     * Best-effort monthly remittance breakdown (1st/2nd/3rd month of the quarter).
     *
     * Without an actual BIR remittance ledger, this defaults to 0 and leaves
     * the amounts for manual entry. The totals are still computed from ATC rows.
     */
    protected function monthlyRemittances(Collection $entries, Carbon $from, Carbon $to): array
    {
        return [
            'first' => 0.0,
            'second' => 0.0,
            'third' => 0.0,
        ];
    }

    protected function formatRate(?string $rate, $decimalRate): string
    {
        if (is_string($rate) && trim($rate) !== '') {
            return trim($rate);
        }

        if ($decimalRate !== null) {
            return rtrim(rtrim(number_format((float) $decimalRate * 100, 4, '.', ''), '0'), '.').'%';
        }

        return '';
    }
}
