<?php
namespace App\Livewire\Masterlist\Customers\Component;
use App\Models\Customer;
use Livewire\Attributes\On;
use Livewire\Component;
class SelectInput extends Component
{
    public $form_type;
    public $is_detail_show;
    public $defaultValue;
    public $customerId;
    public $for_progress_billing = false;

    public function mount($form_type = 'create', $is_detail_show = false, $defaultValue = null, $for_progress_billing = false) {
        $this->is_detail_show = $is_detail_show;
        $this->defaultValue = $defaultValue;
        $this->form_type = $form_type;
        $this->for_progress_billing = $for_progress_billing;
    }

    #[On('dispatchCustomerId')]
    public function dispatchCustomerId($customer_id)
    {
        if (!$customer_id) {
            return;
        }
        $this->dispatch(
            'customer_id',
            customer_id: $customer_id
        );
    }

    #[On('fetchCustomer')]
    public function fetchCustomer($customer_id)
    {
        if (!$customer_id) {
            return;
        }
        $customer = Customer::find($customer_id);
        $address = $customer->activeAddress()?->entry_display;
        if ($this->is_detail_show) {
            $this->skipRender();
            $this->dispatch(
                'customer_details',
                customer: $customer,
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
        $options = Customer::organizationWide()
            ->where('is_active', true)
            ->orderBy('created_at')
            ->get()
            ->unique('entry')
            ->pluck('entry', 'id')
            ->toArray();

        return view('livewire.masterlist.customers.component.select-input', [
            'options' => $options
        ]);
    }
}