<?php

namespace App\Livewire\Masterlist\Vendors;

use App\Models\Vendor;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ContractFileList extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $vendor_code;

    public function mount($vendor_code)
    {
        $this->vendor_code = $vendor_code;
    }

    public function render()
    {
        $vendor = Vendor::where('code', $this->vendor_code)
            ->with('vendorFiles')
            ->first();

        $contract_files = $vendor->vendorFiles;



        return view('livewire.masterlist.vendors.contract-file-list', [
            'vendor' => $vendor,
            'contract_files' => $contract_files
        ]);
    }
}
