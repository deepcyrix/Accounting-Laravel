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

class QuarterlyAlphalistOfPayeesPrefillService
{
    /**
     * Build prefill payload for QAP (Quarterly Alphalist of Payees).
     *
     * QAP supports 1601-EQ: same JE-backed outflow EWT source, grouped by payee/ATC/month.
     */
    public function build(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted'): array
    {
        $entries = $this->postedEntries($organizationId, $from, $to, $status);
        $qapRows = $this->qapRows($entries);

        return [
            'qap_rows' => $qapRows['rows'],
            'incomplete_rows' => $qapRows['incomplete_rows'],
            'totals' => [
                'total_tax_base' => round(collect($qapRows['rows'])->sum('tax_base'), 2),
                'total_tax_withheld' => round(collect($qapRows['rows'])->sum('tax_withheld'), 2),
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
                $status === 'All'
                    ? $q->whereIn('name', ['Posted', 'For Posting'])
                    : $q->where('name', $status);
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

    protected function qapRows(Collection $entries): array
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
            $this->mergeItemsIntoQapRows($grouped, $this->itemsForJournable($journable), $journable, $entry);
        }

        foreach ($paymentRequestEntries as $entry) {
            $journable = $entry->journable;

            if (! $journable) {
                continue;
            }

            foreach ($this->vouchersFromPaymentRequest($journable, $countedVoucherKeys) as $voucher) {
                $countedVoucherKeys[$this->voucherKey($voucher)] = true;
                $this->mergeItemsIntoQapRows($grouped, $this->itemsForJournable($voucher), $voucher, $entry);
            }
        }

        $rows = array_values(array_map(function (array $row) {
            $row['tax_base'] = round($row['tax_base'], 2);
            $row['tax_withheld'] = round($row['tax_withheld'], 2);

            return $row;
        }, $grouped));

        usort($rows, function ($a, $b) {
            return strcmp(
                ($a['month'] ?? '').'|'.($a['registered_name'] ?? '').'|'.($a['atc'] ?? ''),
                ($b['month'] ?? '').'|'.($b['registered_name'] ?? '').'|'.($b['atc'] ?? '')
            );
        });

        foreach ($rows as $index => &$row) {
            $row['seq'] = $index + 1;
        }
        unset($row);

        return [
            'rows' => $rows,
            'incomplete_rows' => [],
        ];
    }

    protected function mergeItemsIntoQapRows(array &$grouped, Collection $items, object $journable, JournalEntry $entry): void
    {
        $this->loadPayeeRelation($journable);
        $payee = $this->payeeForJournable($journable);
        $month = $entry->journal_date ? Carbon::parse($entry->journal_date)->format('F') : '';

        foreach ($items as $item) {
            $taxCode = $item->taxCode;

            if (! $taxCode) {
                continue;
            }

            $atc = $taxCode->code ?? '';
            $key = implode('|', [
                $month,
                $payee['tin'] !== '' ? $payee['tin'] : 'NO-TIN',
                $payee['display_name'] !== '' ? $payee['display_name'] : 'NO-NAME',
                $atc,
            ]);

            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'month' => $month,
                    'tin' => $payee['tin'],
                    'registered_name' => $payee['display_name'],
                    'corporation' => $payee['corporation'],
                    'last_name' => $payee['last_name'],
                    'first_name' => $payee['first_name'],
                    'middle_name' => $payee['middle_name'],
                    'atc' => $atc,
                    'details' => $taxCode->description ?? '',
                    'nature_of_income_payment' => $taxCode->description ?? '',
                    'tax_rate' => $this->formatRate($taxCode->rate ?? null, $taxCode->decimal_rate ?? null),
                    'tax_base' => 0.0,
                    'tax_withheld' => 0.0,
                ];
            }

            $grouped[$key]['tax_base'] += (float) ($item->ewt_taxable_base ?? 0);
            $grouped[$key]['tax_withheld'] += (float) ($item->ewt_amount ?? 0);
        }
    }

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

        return collect($journable->{$relation})->filter(function ($item) {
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

    protected function loadPayeeRelation(object $journable): void
    {
        if (method_exists($journable, 'payee') && ! $journable->relationLoaded('payee')) {
            try {
                $journable->load('payee.addresses');
            } catch (\Throwable $e) {
                // Ignore missing relation/load issues; fallback fields will be used.
            }
        }

        if (method_exists($journable, 'supplier') && ! $journable->relationLoaded('supplier')) {
            try {
                $journable->load('supplier.addresses');
            } catch (\Throwable $e) {
                //
            }
        }

        if (method_exists($journable, 'vendor') && ! $journable->relationLoaded('vendor')) {
            try {
                $journable->load('vendor.addresses');
            } catch (\Throwable $e) {
                //
            }
        }
    }

    protected function payeeForJournable(object $journable): array
    {
        $payee = null;

        foreach (['payee', 'supplier', 'vendor'] as $relation) {
            if (method_exists($journable, $relation)) {
                $candidate = $journable->{$relation};
                if ($candidate) {
                    $payee = $candidate;
                    break;
                }
            }
        }

        $corporation = '';
        $lastName = '';
        $firstName = '';
        $middleName = '';
        $tin = '';

        if ($payee) {
            $corporation = trim((string) (data_get($payee, 'company_name') ?: data_get($payee, 'registered_name') ?: ''));
            $lastName = trim((string) (data_get($payee, 'last_name') ?: ''));
            $firstName = trim((string) (data_get($payee, 'first_name') ?: ''));
            $middleName = trim((string) (data_get($payee, 'middle_name') ?: ''));
            $tin = trim((string) (data_get($payee, 'tin') ?: data_get($payee, 'tin_number') ?: ''));

            if ($corporation === '' && ($lastName !== '' || $firstName !== '')) {
                // Individual payee: keep name parts; leave corporation blank.
            } elseif ($corporation === '') {
                $corporation = trim((string) (data_get($payee, 'name') ?: data_get($payee, 'entry') ?: ''));
            }
        } else {
            // Fallback to direct journable fields.
            $corporation = trim((string) (
                data_get($journable, 'payee_name')
                ?: data_get($journable, 'registered_name')
                ?: data_get($journable, 'company_name')
                ?: data_get($journable, 'supplier_name')
                ?: data_get($journable, 'vendor_name')
                ?: data_get($journable, 'name')
                ?: ''
            ));
            $lastName = trim((string) (data_get($journable, 'last_name') ?: ''));
            $firstName = trim((string) (data_get($journable, 'first_name') ?: ''));
            $middleName = trim((string) (data_get($journable, 'middle_name') ?: ''));
            $tin = trim((string) (
                data_get($journable, 'payee_tin')
                ?: data_get($journable, 'tin')
                ?: data_get($journable, 'tin_number')
                ?: data_get($journable, 'supplier_tin')
                ?: data_get($journable, 'vendor_tin')
                ?: ''
            ));
        }

        $displayName = $corporation;
        if ($displayName === '') {
            $displayName = trim(implode(' ', array_filter([$firstName, $middleName, $lastName])));
        }

        $address = $this->partyAddress($payee);

        return [
            'display_name' => $displayName,
            'corporation' => $corporation,
            'last_name' => $lastName,
            'first_name' => $firstName,
            'middle_name' => $middleName,
            'tin' => $tin,
            'address' => $address,
        ];
    }

    protected function partyAddress($party): string
    {
        if (! $party) {
            return '';
        }

        $address = $party->addresses?->first();

        if (! $address) {
            return '';
        }

        return trim(implode(', ', array_filter([
            trim((string) ($address->street ?? '')),
            trim((string) ($address->barangay ?? '')),
            trim((string) ($address->city ?? '')),
            trim((string) ($address->province ?? '')),
            trim((string) ($address->zip ?? '')),
        ])));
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
