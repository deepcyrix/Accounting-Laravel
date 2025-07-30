<?php

namespace App\Livewire\Reports\FilterComponents;

use App\Models\Vendor;
use Livewire\Component;

class VendorSelect extends Component
{

    public $vendors = [];

    public $name;

    public $requestVendor;

    public function mount(string $name = 'vendor', $requestVendor)
    {
        $this->name = $name;
        $this->requestVendor = $requestVendor;
    }
    public function render()
    {
        $this->vendors = Vendor::select([
                'id',
                'code',
                'organization_id',
                'first_name',
                'last_name',
                'company_name'
            ])
            ->organizationWide()
            ->whereHas('paymentRequests')
            ->get();
        
        return view('livewire.reports.filter-components.vendor-select');
    }
}
