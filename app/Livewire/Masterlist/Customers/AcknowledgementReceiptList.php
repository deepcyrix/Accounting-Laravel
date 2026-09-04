<?php

namespace App\Livewire\Masterlist\Customers;

use App\Helpers\CollectionHelper;
use App\Models\Customer;
use Livewire\Component;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithPagination;

class AcknowledgementReceiptList extends Component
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
                'acknowledgementReceipts'
            ])
            ->first();

        $data = $customer->acknowledgementReceipts;
        $acknowledgementReceipts = CollectionHelper::paginate($data, 10);

        return view('livewire.masterlist.customers.acknowledgement-receipt-list', [
            'acknowledgementReceipts' => $acknowledgementReceipts
        ]);
    }
}
