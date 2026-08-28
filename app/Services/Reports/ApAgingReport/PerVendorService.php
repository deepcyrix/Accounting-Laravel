<?php

namespace App\Services\Reports\ApAgingReport;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;

class PerVendorService
{
    public function defaultSort($vendor, Carbon $reportDate)
    {
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->map(function ($item) use ($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getEntry($vendor)
    {
        $companyName = $vendor->company_name ? trim($vendor->company_name) : '';
        if ($companyName !== '') {
            return $companyName;
        } else {
            $fullName = $vendor->first_name ? trim("{$vendor->first_name} {$vendor->last_name}") : '';

            return $fullName !== '' ? $fullName : null;
        }
    }

    public function getCurrent($vendor, Carbon $reportDate): float|int
    {
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '>=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getOneThirty($vendor, Carbon $reportDate): float|int
    {
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $reportDate->copy()->subDays(1))
            ->where('req_payment_date', '>=', $reportDate->copy()->subDays(30))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getThirtySixty($vendor, Carbon $reportDate): float|int
    {
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $reportDate->copy()->subDays(30))
            ->where('req_payment_date', '>=', $reportDate->copy()->subDays(60))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getSixtyNinety($vendor, Carbon $reportDate): float|int
    {
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $reportDate->copy()->subDays(60))
            ->where('req_payment_date', '>=', $reportDate->copy()->subDays(90))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getOverNinety($vendor, Carbon $reportDate): float|int
    {
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate->copy())
            ->where('req_payment_date', '<', $reportDate->copy()->subDays(90))
            ->map(function ($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
    }

    public function getGrandTotal($vendor, Carbon $reportDate)
    {
        return $vendor->paymentRequests
            ->where('request_date', '<=', $reportDate)
            ->map(function($item) use($reportDate) {
                $amount = $item->total_amt - $item->relatedVoucher()->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })->sum();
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
        return ['getEntry', 'getCurrent', 'getOneThirty', 'getThirtySixty',
                'getSixtyNinety', 'getOverNinety', 'getGrandTotal'];
    }

    protected function sortValue($vendor, $sort, Carbon $reportDate)
    {
        return match ($sort) {
            'getEntry' => $this->getEntry($vendor),
            'getCurrent' => $this->getCurrent($vendor, $reportDate),
            'getOneThirty' => $this->getOneThirty($vendor, $reportDate),
            'getThirtySixty' => $this->getThirtySixty($vendor, $reportDate),
            'getSixtyNinety' => $this->getSixtyNinety($vendor, $reportDate),
            'getOverNinety' => $this->getOverNinety($vendor, $reportDate),
            'getGrandTotal' => $this->getGrandTotal($vendor, $reportDate),
            default => null,
        };
    }

    public function sortAndPaginate($query, bool $isPaginated, $reportDate = null, $sort = 'defaultSort', $direction = 'desc')
    {
        $reportDate = $reportDate ? Carbon::parse($reportDate) : Carbon::now();

        $sorted = $this->sortRows($query->get(), $sort, $direction, $reportDate);

        if ($isPaginated) {
            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }
}