<?php

namespace App\Livewire\Masterlist\Vendors;

use App\Helpers\CollectionHelper;
use App\Models\Vendor;
use Livewire\Component;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithPagination;

class TelexVoucherList extends Component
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
        $vendor = Vendor::organizationWide()
            ->where('code', $this->vendor_code)
            ->with([
                'telexVouchers'
            ])
            ->first();

        $data = $vendor->telexVouchers;
        $telexVouchers = CollectionHelper::paginate($data, 10);

        return view('livewire.masterlist.vendors.telex-voucher-list',[
            'telexVouchers' => $telexVouchers,
        ]);
    }
}
