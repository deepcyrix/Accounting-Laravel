<?php

namespace App\Services\Reports\Overpayment;

use App\Helpers\CollectionHelper;

class OverpaymentReportService
{

    public function defaultSort($invoice)
    {
        return $invoice->code;
    }

    public function getEntry($invoice)
    {
        $companyName = $invoice->customer->company_name ? trim($invoice->customer->company_name) : '';
        if ($companyName !== '') {
            return $companyName;
        } else {
            $fullName = $invoice->customer->first_name ? trim("{$invoice->customer->first_name} {$invoice->customer->last_name}") : '';

            return $fullName !== '' ? $fullName : null;
        }
    }

    public function getAmount($invoice)
    {
        $credit = $invoice->histories->sum('credit');
        return $credit;
    }
    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated)
    {
        $sort = request()->get('sort', 'defaultSort');
        $direction = request()->get('direction', 'asc');


        // Fetch data as a collection and sort
        $sorted = $query->get()
            ->sort(function ($a, $b) use ($sort, $direction) {
                $method = method_exists($this, $sort) ? $sort : 'defaultSort';

                $valueA = $this->$method($a);
                $valueB = $this->$method($b);

                return $direction === 'asc'
                    ? $valueA <=> $valueB
                    : $valueB <=> $valueA;
            });

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }
}