<?php

namespace App\Livewire\Masterlist\Customers;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ContractFileList extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $customer_code;

    public function mount($customer_code)
    {
        $this->customer_code = $customer_code;
    }

    public function render()
    {
        $customer = Customer::where('code', $this->customer_code)
            ->with('customerFiles')
            ->first();

        $contract_files = $customer->customerFiles;

        return view('livewire.masterlist.customers.contract-file-list', [
            'customer' => $customer,
            'contract_files' => $contract_files
        ]);
    }
}
