<?php

namespace App\Services\Reports\TaxReports;

use App\Models\Inflows\Invoice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class SawtPrefillService
{
    /**
     * Build prefill payload for SAWT (Summary Alphalist of Withholding Taxes).
     */
    public function build(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted'): array
    {
        $invoices = $this->invoices($organizationId, $from, $to);
        $sawtRows = $this->sawtRows($invoices);

        return [
            'sawt_rows' => $sawtRows,
            'totals' => [
                'total_amount' => round(collect($sawtRows)->sum('amount'), 2),
                'total_withheld' => round(collect($sawtRows)->sum('withheld'), 2),
            ],
            'meta' => [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'entry_count' => $invoices->count(),
                'status' => $status,
            ],
        ];
    }

    protected function invoices(int $organizationId, Carbon $from, Carbon $to): Collection
    {
        return Invoice::query()
            ->where('organization_id', $organizationId)
            ->whereBetween('inv_date', [$from->toDateString(), $to->toDateString()])
            ->where(function ($q) {
                $q->whereNotNull('tax_code_id')
                    ->orWhere('ewt', '>', 0);
            })
            ->with(['customer', 'taxCode', 'invoiceItems.taxCode'])
            ->get();
    }

    protected function sawtRows(Collection $invoices): array
    {
        $grouped = [];

        foreach ($invoices as $invoice) {
            $customer = $invoice->customer;
            $taxCode = $invoice->taxCode;

            if (! $taxCode) {
                $taxCode = $invoice->invoiceItems?->first(fn ($item) => ! empty($item->tax_code_id))?->taxCode;
            }

            $tin = trim((string) (data_get($customer, 'tin') ?: ''));
            $registeredName = $this->customerName($customer);
            $atc = (string) (data_get($taxCode, 'code') ?: '');
            $rate = $this->formatRate(data_get($taxCode, 'rate'), data_get($taxCode, 'decimal_rate'));
            $month = $invoice->inv_date ? Carbon::parse($invoice->inv_date)->format('M j') : '';
            $quarterFiled = $invoice->inv_date ? 'Q'.Carbon::parse($invoice->inv_date)->quarter : '';

            $key = implode('|', [$quarterFiled, $month, $tin !== '' ? $tin : 'NO-TIN', $registeredName !== '' ? $registeredName : 'NO-NAME', $atc]);

            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'quarter_filed' => $quarterFiled,
                    'month' => $month,
                    'tin' => $tin,
                    'registered_name' => $registeredName,
                    'atc' => $atc,
                    'amount' => 0.0,
                    'rate' => $rate,
                    'withheld' => 0.0,
                ];
            }

            $grouped[$key]['amount'] += (float) ($invoice->subtotal ?? $invoice->total ?? 0);
            $grouped[$key]['withheld'] += (float) ($invoice->ewt ?? 0);
        }

        $rows = array_values(array_map(function (array $row) {
            $row['amount'] = round($row['amount'], 2);
            $row['withheld'] = round($row['withheld'], 2);

            return $row;
        }, $grouped));

        usort($rows, function ($a, $b) {
            return strcmp(
                ($a['quarter_filed'] ?? '').'|'.($a['month'] ?? '').'|'.($a['registered_name'] ?? '').'|'.($a['atc'] ?? ''),
                ($b['quarter_filed'] ?? '').'|'.($b['month'] ?? '').'|'.($b['registered_name'] ?? '').'|'.($b['atc'] ?? '')
            );
        });

        return $rows;
    }

    protected function customerName($customer): string
    {
        if (! $customer) {
            return '';
        }

        $company = trim((string) (data_get($customer, 'company_name') ?: ''));
        if ($company !== '') {
            return $company;
        }

        $name = trim(implode(' ', array_filter([
            trim((string) (data_get($customer, 'first_name') ?: '')),
            trim((string) (data_get($customer, 'middle_name') ?: '')),
            trim((string) (data_get($customer, 'last_name') ?: '')),
        ])));

        if ($name !== '') {
            return $name;
        }

        return trim((string) (data_get($customer, 'name') ?: data_get($customer, 'entry') ?: ''));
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
