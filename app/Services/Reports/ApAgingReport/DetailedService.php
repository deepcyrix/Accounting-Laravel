<?php

namespace App\Services\Reports\ApAgingReport;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;

class DetailedService
{
    public function defaultSort($paymentRequest, Carbon $reportDate)
    {
        return null;
    }

    public function getCurrent($paymentRequest, Carbon $reportDate): float|int
    {
        $total = 0;
        if ($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date >= $reportDate->copy()) {
            $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
        }
        return $total;
    }

    public function getOneThirty($paymentRequest, Carbon $reportDate): float|int
    {
        $total = 0;
        if ($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date < $reportDate->copy(1) && $paymentRequest->req_payment_date >= $reportDate->copy()->subDays(30)) {
            $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
        }
        return $total;
    }

    public function getThirtySixty($paymentRequest, Carbon $reportDate): float|int
    {
        $total = 0;
        if ($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date < $reportDate->copy(30) && $paymentRequest->req_payment_date >= $reportDate->copy()->subDays(60)) {
            $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
        }
        return $total;
    }

    public function getSixtyNinety($paymentRequest, Carbon $reportDate): float|int
    {
        $total = 0;
        if ($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date < $reportDate->copy(60) && $paymentRequest->req_payment_date >= $reportDate->copy()->subDays(90)) {
            $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
        }
        return $total;
    }

    public function getOverNinety($paymentRequest, Carbon $reportDate): float|int
    {
        $total = 0;
        if ($paymentRequest->request_date <= $reportDate->copy() && $paymentRequest->req_payment_date < $reportDate->copy(90)) {
            $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
        }
        return $total;
    }

    public function getGrandTotal($paymentRequest, Carbon $reportDate)
    {
        $total = 0;
        if ($paymentRequest->request_date <= $reportDate->copy()) {
            $total = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
        }
        return $total;
    }

    public function sortRows($rows, $sort, $direction, Carbon $reportDate)
    {
        $sort = in_array($sort, $this->sortKeys(), true) ? $sort : 'defaultSort';

        return $rows->sort(function ($a, $b) use ($sort, $direction, $reportDate) {
            $valueA = $this->sortValue($a, $sort, $reportDate);
            $valueB = $this->sortValue($b, $sort, $reportDate);

            if ($valueA === null && $valueB === null) return 0;
            if ($valueA === null) return 1;
            if ($valueB === null) return -1;

            $cmp = is_numeric($valueA) && is_numeric($valueB)
                ? $valueA <=> $valueB
                : strcasecmp((string) $valueA, (string) $valueB);

            return $direction === 'asc' ? $cmp : -$cmp;
        })->values();
    }

    protected function sortKeys(): array
    {
        return ['code', 'request_date', 'vendor', 'total', 'req_payment_date',
                'getOutstandingAmount', 'getDaysOutstanding',
                'getCurrent', 'getOneThirty', 'getThirtySixty', 'getSixtyNinety',
                'getOverNinety', 'getGrandTotal'];
    }

    protected function sortValue($paymentRequest, $sort, Carbon $reportDate)
    {
        return match ($sort) {
            'code' => $paymentRequest->code,
            'request_date' => $paymentRequest->request_date,
            'vendor' => $paymentRequest->payee?->entry,
            'total' => $paymentRequest->total_amt,
            'req_payment_date' => $paymentRequest->req_payment_date,
            'getOutstandingAmount' => $this->getGrandTotal($paymentRequest, $reportDate),
            'getDaysOutstanding' => isPastDue($paymentRequest->req_payment_date, $reportDate->toDateString())
                ? daysPastDue($paymentRequest->req_payment_date, $reportDate->toDateString())
                : 0,
            'getCurrent' => $this->getCurrent($paymentRequest, $reportDate),
            'getOneThirty' => $this->getOneThirty($paymentRequest, $reportDate),
            'getThirtySixty' => $this->getThirtySixty($paymentRequest, $reportDate),
            'getSixtyNinety' => $this->getSixtyNinety($paymentRequest, $reportDate),
            'getOverNinety' => $this->getOverNinety($paymentRequest, $reportDate),
            'getGrandTotal' => $this->getGrandTotal($paymentRequest, $reportDate),
            default => null,
        };
    }

    public function sortAndPaginate($query, bool $isPaginated, $reportDate = null, $sort = 'defaultSort', $direction = 'asc')
    {
        $reportDate = $reportDate ? Carbon::parse($reportDate) : Carbon::now();

        $sorted = $this->sortRows($query->get(), $sort, $direction, $reportDate);

        if ($isPaginated) {
            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }
}