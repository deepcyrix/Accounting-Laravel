<?php

namespace App\Livewire\Reports\FilterComponents;

use App\Models\Customer;
use Livewire\Component;

class CustomerSelect extends Component
{
    public $customers = [];

    public $name;

    public $requestCustomer;

    public $clearable;

    public function mount(string $name = 'customer', $requestCustomer = null, $clearable = false)
    {
        $this->name = $name;
        $this->requestCustomer = $requestCustomer;
        $this->clearable = $clearable;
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
