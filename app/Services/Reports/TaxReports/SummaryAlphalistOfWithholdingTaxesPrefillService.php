<?php

namespace App\Services\Reports\TaxReports;

use App\Models\Core\JournalEntry;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class SummaryAlphalistOfWithholdingTaxesPrefillService
{
    /**
     * Build prefill payload for SAWT (Summary Alphalist of Withholding Taxes).
     *
     * SAWT summarizes creditable withholding taxes withheld by customers on the
     * taxpayer's income (supported by BIR Form 2307). Source is JE-backed inflow
     * invoice entries with EWT/tax code data.
     */
    public function build(int $organizationId, Carbon $from, Carbon $to, string $status = 'Posted'): array
    {
        $entries = $this->postedEntries($organizationId, $from, $to, $status);
        $sawtRows = $this->sawtRows($entries);

        return [
            'sawt_rows' => $sawtRows['rows'],
            'totals' => [
                'total_amount' => round(collect($sawtRows['rows'])->sum('amount'), 2),
                'total_withheld' => round(collect($sawtRows['rows'])->sum('withheld'), 2),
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
            ->whereIn('journable_type', [Invoice::class, AcknowledgementReceipt::class])
            ->with(['journable'])
            ->get();
    }

    protected function sawtRows(Collection $entries): array
    {
        $grouped = [];
        $seenInvoices = [];

        foreach ($entries as $entry) {
            $document = $entry->journable;

            if (! $document instanceof Invoice && ! $document instanceof AcknowledgementReceipt) {
                continue;
            }

            $docKey = class_basename($document).':'.$document->id;
            if (isset($seenInvoices[$docKey])) {
                continue;
            }
            $seenInvoices[$docKey] = true;

            $this->loadDocumentRelations($document);

            $hasEwt = ! empty($document->tax_code_id)
                || (float) ($document->ewt ?? 0) > 0
                || (method_exists($document, 'invoiceItems') && $document->relationLoaded('invoiceItems') && $document->invoiceItems?->contains(fn ($item) => ! empty($item->tax_code_id)));

            if (! $hasEwt) {
                continue;
            }

            $customer = method_exists($document, 'customer') ? $document->customer : null;
            $taxCode = $document->taxCode ?? null;

            if (! $taxCode && method_exists($document, 'invoiceItems')) {
                $taxCode = $document->invoiceItems?->first(fn ($item) => ! empty($item->tax_code_id))?->taxCode;
            }

            $tin = trim((string) (data_get($customer, 'tin') ?: ''));
            $registeredName = $this->customerName($customer);
            $atc = (string) (data_get($taxCode, 'code') ?: '');
            $rate = $this->formatRate(data_get($taxCode, 'rate'), data_get($taxCode, 'decimal_rate'));
            $taxableDate = $entry->journal_date
                ? Carbon::parse($entry->journal_date)
                : ($document->inv_date ?? $document->received_date ? Carbon::parse($document->inv_date ?? $document->received_date) : null);
            $month = $taxableDate ? $taxableDate->format('F') : '';
            $monthOrder = $taxableDate ? (int) $taxableDate->format('n') : 0;
            $quarterFiled = $taxableDate ? 'Q'.$taxableDate->quarter : '';

            $key = implode('|', [$quarterFiled, $month, $tin !== '' ? $tin : 'NO-TIN', $registeredName !== '' ? $registeredName : 'NO-NAME', $atc]);

            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'quarter_filed' => $quarterFiled,
                    'month' => $month,
                    '_month_order' => $monthOrder,
                    'tin' => $tin,
                    'registered_name' => $registeredName,
                    'atc' => $atc,
                    'amount' => 0.0,
                    'rate' => $rate,
                    'withheld' => 0.0,
                ];
            }

            $grouped[$key]['amount'] += (float) ($document->subtotal ?? $document->total ?? $document->amount ?? 0);
            $grouped[$key]['withheld'] += (float) ($document->ewt ?? 0);
        }

        $rows = array_values(array_map(function (array $row) {
            $row['amount'] = round($row['amount'], 2);
            $row['withheld'] = round($row['withheld'], 2);

            return $row;
        }, $grouped));

        usort($rows, function ($a, $b) {
            return [$a['quarter_filed'] ?? '', $a['_month_order'] ?? 0, $a['registered_name'] ?? '', $a['atc'] ?? '']
                <=> [$b['quarter_filed'] ?? '', $b['_month_order'] ?? 0, $b['registered_name'] ?? '', $b['atc'] ?? ''];
        });

        $rows = array_values(array_map(function (array $row) {
            unset($row['_month_order']);

            return $row;
        }, $rows));

        return [
            'rows' => $rows,
        ];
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

    protected function loadDocumentRelations(object $document): void
    {
        if (method_exists($document, 'customer') && ! $document->relationLoaded('customer')) {
            try {
                $document->load('customer.addresses');
            } catch (\Throwable $e) {
            }
        } elseif (method_exists($document, 'customer') && $document->relationLoaded('customer') && $document->customer && ! $document->customer->relationLoaded('addresses')) {
            try {
                $document->customer->load('addresses');
            } catch (\Throwable $e) {
            }
        }
        if (method_exists($document, 'taxCode') && ! $document->relationLoaded('taxCode')) {
            try {
                $document->load('taxCode');
            } catch (\Throwable $e) {
            }
        }
        if (method_exists($document, 'invoiceItems') && ! $document->relationLoaded('invoiceItems')) {
            try {
                $document->load('invoiceItems.taxCode');
            } catch (\Throwable $e) {
            }
        }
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
