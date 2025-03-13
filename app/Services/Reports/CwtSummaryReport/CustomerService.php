<?php

namespace App\Services\Reports\CwtSummaryReport;

use App\Helpers\CollectionHelper;
use App\Models\Project;

class CustomerService 
{

    public function defaultSort($customer)
    {
        return null; // Example default column
    }

    /**
     * Get the full name or company name of Customer
     * @param mixed $customer
     * @return string|null
     */
    public function getEntry($customer)
    {
        $companyName = $customer->company_name ? trim($customer->company_name) : '';
        if ($companyName !== '') {
            return $companyName;
        } else {
            $fullName = $customer->first_name ? trim("{$customer->first_name} {$customer->last_name}") : '';

            return $fullName !== '' ? $fullName : null;
        }
    }

    public function getTotalTaxCertReceivable($customer)
    {
        return $customer->total_tax_cert_receivable;
    }

    public function getTotalTaxCertOnHand($customer)
    {
        return $customer->total_tax_cert_on_hand;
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

            return CollectionHelper::paginate($sorted, 25);
        }

        return $sorted;
    }
}