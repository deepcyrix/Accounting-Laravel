<?php

namespace App\Livewire\Core\Address;

use App\Models\Address;
use App\Models\Customer;
use Livewire\Component;

class CustomerAddressModal extends Component
{

    public $customer_id;
    public $addresses = [];
    
    public $selected_address = "";

    public $preview_address;
    protected $listeners = ['setCustomerId'];

    public function setCustomerId($customerId)
    {
        $this->customer_id = $customerId;
        // You can now fetch addresses for this customer
        $this->loadAddresses();
    }

    public function loadAddresses()
    {
        $customer = Customer::findOrFail($this->customer_id);
        $this->addresses = $customer->addresses;
    }

    public function updatedSelectedAddress()
    {
        $address = Address::findOrFail($this->selected_address);
        $this->preview_address = $address->entry;
    }

    public function render()
    {
        return view('livewire.core.address.customer-address-modal');
    }
}
