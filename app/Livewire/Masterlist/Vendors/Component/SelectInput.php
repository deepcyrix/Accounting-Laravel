<?php

namespace App\Livewire\Masterlist\Vendors\Component;

use App\Models\Vendor;
use Livewire\Attributes\On;
use Livewire\Component;

class SelectInput extends Component
{
    public $form_type;
    public $is_detail_show;
    public $defaultValue;

    public $vendorId;

    public function mount($form_type = 'create', $is_detail_show = false, $defaultValue = null) {
        $this->is_detail_show = $is_detail_show;
        $this->defaultValue = $defaultValue;
        $this->form_type = $form_type;
    }

    #[On('fetchVendor')]
    public function fetchVendor($vendor_id)
    {
        if (!$vendor_id) {
            return;
        }

        $vendor = Vendor::find($vendor_id);
        $address = $vendor?->activeAddress()?->entry_display
            ?? $vendor?->primaryAddress()?->entry_display
            ?? $vendor?->addresses()->first()?->entry_display;

        if ($this->is_detail_show) {
            $this->skipRender();
            $this->dispatch(
                'vendor_details',
                vendor: $vendor,
                address: $address
            );
        } else {
            $this->skipRender();
            $this->dispatch(
                'payee_primary_address',
                address: $address
            );
        }
    }

    public function render()
    {
        $options = Vendor::organizationWide()
            ->where('is_active', true)
            ->orderBy('created_at')
            ->get()
            ->pluck('entry', 'id')
            ->toArray();

        return view('livewire.masterlist.vendors.component.select-input', [
            'options' => $options
        ]);
    }
}