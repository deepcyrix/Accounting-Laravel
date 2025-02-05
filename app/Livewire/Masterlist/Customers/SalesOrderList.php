<?php

namespace App\Livewire\Masterlist\Customers;

use App\Helpers\CollectionHelper;
use App\Models\Customer;
use Livewire\Component;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithPagination;

class SalesOrderList extends Component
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
        $customer = Customer::organizationWide()
            ->where('code', $this->customer_code)
            ->with([
                'salesOrders' => function($query) {
                    $query->where('category', 'sales');
                }
            ])
            ->first();

        $data = $customer->salesOrders;
        $salesOrders = CollectionHelper::paginate($data, 10);

        return view('livewire.masterlist.customers.sales-order-list',[
            'salesOrders' => $salesOrders,
        ]);
    }
}
