<?php

namespace App\Livewire\Core\Address;

use App\Models\Address;
use App\Models\Vendor;
use Livewire\Component;

class VendorAddressModal extends Component
{

    public $vendor_id;
    public $addresses = [];
    
    public $selected_address = "";

    public $preview_address;
    protected $listeners = ['setVendorId'];

    public function setVendorId($vendorId)
    {
        $this->vendor_id = $vendorId;
        // You can now fetch addresses for this vendor
        $this->loadAddresses();
    }

    public function loadAddresses()
    {
        $vendor = Vendor::findOrFail($this->vendor_id);
        $this->addresses = $vendor->addresses;
    }

    public function updatedSelectedAddress()
    {
        $address = Address::findOrFail($this->selected_address);
        $this->preview_address = $address->entry;
    }

    public function render()
    {
        return view('livewire.core.address.vendor-address-modal');
    }
}
