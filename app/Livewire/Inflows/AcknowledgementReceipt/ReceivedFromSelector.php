<?php

namespace App\Livewire\Inflows\AcknowledgementReceipt;

use App\Models\Customer;
use App\Models\Vendor;
use Livewire\Component;

class ReceivedFromSelector extends Component
{
    public string $name = 'received_from';
    public string $value = '';
    public string $selectedOption = '';
    public bool $isLocked = false;

    public function mount(string $name = 'received_from', ?string $value = null)
    {
        $this->name = $name;
        $this->value = $value ?? '';

        if ($this->value !== '') {
            $this->selectedOption = $this->matchSelectedOption($this->value);
            $this->isLocked = $this->selectedOption !== '';
        }
    }

    public function updatedSelectedOption(?string $selection): void
    {
        if (empty($selection)) {
            $this->selectedOption = '';
            $this->isLocked = false;
            $this->value = '';
            return;
        }

        [$type, $id] = explode(':', $selection, 2);

        $name = match ($type) {
            'customer' => Customer::query()->find($id)?->entry,
            'vendor' => Vendor::query()->find($id)?->entry,
            default => null,
        };

        if ($name) {
            $this->value = $name;
            $this->isLocked = true;
            return;
        }

        $this->value = '';
        $this->isLocked = false;
    }

    public function updatedValue(string $value): void
    {
        if ($this->isLocked) {
            $this->value = $this->selectedOption ? $this->resolveSelectedOptionName($this->selectedOption) : $value;
            return;
        }

        // $this->value = trim($value);
    }

    public function clearSelection(): void
    {
        $this->selectedOption = '';
        $this->isLocked = false;
        $this->value = '';
    }

    public function render()
    {
        return view('livewire.inflows.acknowledgement-receipt.received-from-selector', [
            'options' => $this->getOptions(),
        ]);
    }

    protected function getOptions(): array
    {
        $customerOptions = Customer::organizationWide()
            ->where('is_active', true)
            ->orderBy('company_name')
            ->orderBy('first_name')
            ->get()
            ->mapWithKeys(fn ($customer) => [
                'customer:' . $customer->id => 'Customer - ' . ($customer->entry ?? 'Unknown customer'),
            ])
            ->toArray();

        $vendorOptions = Vendor::organizationWide()
            ->where('is_active', true)
            ->orderBy('company_name')
            ->orderBy('first_name')
            ->get()
            ->mapWithKeys(fn ($vendor) => [
                'vendor:' . $vendor->id => 'Vendor - ' . ($vendor->entry ?? 'Unknown vendor'),
            ])
            ->toArray();

        return array_merge($customerOptions, $vendorOptions);
    }

    protected function matchSelectedOption(string $value): string
    {
        if ($value === '') {
            return '';
        }

        $normalizedValue = trim($value);

        foreach (Customer::organizationWide()->where('is_active', true)->get() as $customer) {
            $label = 'Customer - ' . ($customer->entry ?? 'Unknown customer');
            if ($normalizedValue === $customer->entry || $normalizedValue === $label) {
                return 'customer:' . $customer->id;
            }
        }

        foreach (Vendor::organizationWide()->where('is_active', true)->get() as $vendor) {
            $label = 'Vendor - ' . ($vendor->entry ?? 'Unknown vendor');
            if ($normalizedValue === $vendor->entry || $normalizedValue === $label) {
                return 'vendor:' . $vendor->id;
            }
        }

        foreach ($this->getOptions() as $key => $label) {
            if ($key === $normalizedValue || $label === $normalizedValue) {
                return (string) $key;
            }
        }

        return '';
    }

    protected function resolveSelectedOptionName(string $selection): string
    {
        [$type, $id] = explode(':', $selection, 2);

        return match ($type) {
            'customer' => Customer::query()->find($id)?->entry ?? '',
            'vendor' => Vendor::query()->find($id)?->entry ?? '',
            default => '',
        };
    }
}
