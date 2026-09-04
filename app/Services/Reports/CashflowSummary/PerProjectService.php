<?php

namespace App\Services\Reports\CashflowSummary;

use App\Helpers\CollectionHelper;
use Illuminate\Support\Collection;

class PerProjectService
{
    private const INVOICE_SORTABLE = [
        'customer',
        'code',
        'description',
        'category',
        'collection_date',
    ];

    private const OTHER_INFLOW_SORTABLE = [
        'customer',
        'particulars',
        'description',
        'received_date',
    ];

    private const PAYMENT_REQUEST_SORTABLE = [
        'payee',
        'code',
        'description',
        'payment_date',
    ];

    public function sortInvoices(Collection $invoices, ?string $sort, ?string $direction = 'asc'): Collection
    {
        if (!$sort || !in_array($sort, self::INVOICE_SORTABLE, true)) {
            return $invoices;
        }

        $direction = $direction === 'desc' ? 'desc' : 'asc';

        return $invoices->sort(function ($a, $b) use ($sort, $direction) {
            $valueA = $this->invoiceValue($a, $sort);
            $valueB = $this->invoiceValue($b, $sort);

            if ($valueA === null && $valueB === null) return 0;
            if ($valueA === null) return 1;
            if ($valueB === null) return -1;

            $cmp = CollectionHelper::compareValues($valueA, $valueB);

            return $direction === 'asc' ? $cmp : -$cmp;
        })->values();
    }

    public function sortOtherInflows(Collection $inflows, ?string $sort, ?string $direction = 'asc'): Collection
    {
        if (!$sort || !in_array($sort, self::OTHER_INFLOW_SORTABLE, true)) {
            return $inflows;
        }

        $direction = $direction === 'desc' ? 'desc' : 'asc';

        return $inflows->sort(function ($a, $b) use ($sort, $direction) {
            $valueA = $this->otherInflowValue($a, $sort);
            $valueB = $this->otherInflowValue($b, $sort);

            if ($valueA === null && $valueB === null) return 0;
            if ($valueA === null) return 1;
            if ($valueB === null) return -1;

            $cmp = CollectionHelper::compareValues($valueA, $valueB);

            return $direction === 'asc' ? $cmp : -$cmp;
        })->values();
    }

    public function sortPaymentRequests(Collection $paymentRequests, ?string $sort, ?string $direction = 'asc'): Collection
    {
        if (!$sort || !in_array($sort, self::PAYMENT_REQUEST_SORTABLE, true)) {
            return $paymentRequests;
        }

        $direction = $direction === 'desc' ? 'desc' : 'asc';

        return $paymentRequests->sort(function ($a, $b) use ($sort, $direction) {
            $valueA = $this->paymentRequestValue($a, $sort);
            $valueB = $this->paymentRequestValue($b, $sort);

            if ($valueA === null && $valueB === null) return 0;
            if ($valueA === null) return 1;
            if ($valueB === null) return -1;

            $cmp = CollectionHelper::compareValues($valueA, $valueB);

            return $direction === 'asc' ? $cmp : -$cmp;
        })->values();
    }

    private function invoiceValue(array $row, string $sort): mixed
    {
        return match ($sort) {
            'customer' => $row['customer'],
            'code' => $row['code'],
            'description' => $row['description'],
            'category' => $row['category'],
            'collection_date' => $row['transactions']->first()['date'] ?? null,
            default => null,
        };
    }

    private function otherInflowValue($inflow, string $sort): mixed
    {
        return match ($sort) {
            'customer' => $inflow->customer?->entry,
            'particulars' => $inflow->items->first()?->inflow_item,
            'description' => $inflow->description,
            'received_date' => $inflow->received_date,
            default => null,
        };
    }

    private function paymentRequestValue(array $row, string $sort): mixed
    {
        return match ($sort) {
            'payee' => $row['payee'],
            'code' => $row['code'],
            'description' => $row['description'],
            'payment_date' => $row['transactions']->first()['date'] ?? null,
            default => null,
        };
    }
}
