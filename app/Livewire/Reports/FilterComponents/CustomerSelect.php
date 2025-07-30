<?php

namespace App\Livewire\Reports\FilterComponents;

use App\Models\Customer;
use Livewire\Component;

class CustomerSelect extends Component
{
    public $customers = [];

    public $name;

    public $requestCustomer;

    public function mount(string $name = 'customer', $requestCustomer)
    {
        $this->name = $name;
        $this->requestCustomer = $requestCustomer;
    }

    public function render()
    {
        $this->customers = Customer::select([
                'id',
                'code',
                'organization_id',
                'first_name',
                'last_name',
                'company_name'
            ])
            ->organizationWide()
            ->whereHas('invoices')
            ->get();

        return view('livewire.reports.filter-components.customer-select');
    }
}
