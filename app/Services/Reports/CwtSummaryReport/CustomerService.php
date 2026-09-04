<?php

namespace App\Services\Reports\CwtSummaryReport;

use App\Helpers\CollectionHelper;

class CustomerService
{
    public function defaultSort($customer)
    {
        return null;
    }

    public function getEntry($customer)
    {
        $companyName = $customer->company_name ? trim($customer->company_name) : '';
        if ($companyName !== '') {
            return $companyName;
        }
        $fullName = $customer->first_name ? trim("{$customer->first_name} {$customer->last_name}") : '';
        return $fullName !== '' ? $fullName : null;
    }

    public function getTotalTaxCertReceivable($customer)
    {
        return $customer->total_tax_cert_receivable;
    }

    public function getTotalTaxCertOnHand($customer)
    {
        return $customer->total_tax_cert_on_hand;
    }

    public function sortRows($rows, $sort, $direction)
    {
        $sort = in_array($sort, $this->sortKeys(), true) ? $sort : 'defaultSort';

        return $rows->sort(function ($a, $b) use ($sort, $direction) {
            $valueA = $this->sortValue($a, $sort);
            $valueB = $this->sortValue($b, $sort);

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
        return ['code', 'getEntry', 'getTotalTaxCertReceivable', 'getTotalTaxCertOnHand'];
    }

    protected function sortValue($customer, $sort)
    {
        return match ($sort) {
            'code' => $customer->code,
            'getEntry' => $this->getEntry($customer),
            'getTotalTaxCertReceivable' => $this->getTotalTaxCertReceivable($customer),
            'getTotalTaxCertOnHand' => $this->getTotalTaxCertOnHand($customer),
            default => null,
        };
    }

    public function sortAndPaginate($query, bool $isPaginated, $sort = null, $direction = 'asc')
    {
        $rows = $query instanceof \Illuminate\Support\Collection ? $query : $query->get();
        $sorted = $sort !== null
            ? $this->sortRows($rows, $sort, $direction)
            : $rows->values();

        if ($isPaginated) {
            return CollectionHelper::paginate($sorted, 25);
        }

        return $sorted;
    }
}
