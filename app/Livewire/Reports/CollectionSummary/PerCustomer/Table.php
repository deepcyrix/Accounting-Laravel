<?php

namespace App\Livewire\Reports\CollectionSummary\PerCustomer;

use App\Models\Customer;
use App\Services\Reports\CollectionSummary\QueryService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Table extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $customer_id;
    public $organization_id;
    public $category;
    public $isPaginated;
    public $startDate;
    public $endDate;
    public $allCategoryIds;
    public $sortBy = 'collection_date';

    public $sortDirection = 'asc';


    public function mount(
        $customer_id,
        $organization_id,
        // $category,
        $isPaginated = false,
        $startDate,
        $endDate,
        $allCategoryIds,
        $currentPage = 1,
        $sortBy = 'collection_date',
        $sortDirection = 'asc',
    )
    {
        $this->customer_id = $customer_id;
        $this->organization_id = $organization_id;
        // $this->category = $category;
        $this->isPaginated = $isPaginated;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->allCategoryIds = $allCategoryIds;
        if ($sortBy !== 'collection_date') {
            $this->sortBy = $sortBy;
        }
        if ($sortDirection !== 'asc') {
            $this->sortDirection = $sortDirection;
        }

        if ($currentPage != 1) {
            $this->forcePageOne();
        }
    }

    #[On('forcePage')]
    public function forcePageOne()
    {
        $this->gotoPage(1);
    }

    public function render()
    {
        $customer = Customer::organizationWide()
            ->where('id', $this->customer_id)
            ->whereHas('invoices')
            ->first()
            ;

        $prepareQuery = new QueryService();
        $summaryData = $prepareQuery->preparePerCustomerData(
            organization_id: $this->organization_id,
            customer: $customer,
            isPaginated: $this->isPaginated,
            startDate: $this->startDate,
            endDate: $this->endDate,
            allCategoryIds: $this->allCategoryIds,
            sort: $this->sortBy,
            direction: $this->sortDirection,
        );

        return view('livewire.reports.collection-summary.per-customer.table', array_merge([
            'customer' => $customer,
        ], $summaryData));
    }
}
