<?php

namespace App\Livewire\Outflows\PaymentRequest;

use App\Models\Outflows\PaymentRequest;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;

class PaymentRequestItem extends Component
{
    use WithFileUploads;
    public $total = 0;
    public $form_type;

    public array $itemArray = [[
        'particular_id' => null,
        'expense_item' => '',
        'expense_item_amt' => null,
        'expense_item_file' => null,
        'expense_item_purpose' => '',
        'attachments' => null,
        'item_code' => null,
        'payment_request_code' => null,
    ]];

    public function mount($form_type, $payment_request_id = null)
    {  
        $this->form_type = $form_type;
        if ($pr_item_group = old('pr_item_group')) {
            // $this->itemArray = $pr_item_group;
            if ($payment_request_id) {
                $this->loadItemData($payment_request_id, $pr_item_group);
            } else {
                $this->itemArray = $pr_item_group;
                $this->calculateTotals();
            }
            return;
        }
        else if ($payment_request_id) {
            $this->loadItemData($payment_request_id);
        }
    }

    public function loadItemData($payment_request_id, $oldItems = null)
    {
        $payment_request = PaymentRequest::with('paymentRequestItems')
            ->findOrFail($payment_request_id);
        $itemsFromDB = $payment_request->paymentRequestItems;
        if ($oldItems == null) {
            $this->itemArray = $itemsFromDB->map(function ($item) use($payment_request, $oldItems) {
                return [
                    'particular_id' => $oldItem['particular_id'] ?? $item->id,
                    'expense_item' => $oldItem['expense_item'] ?? $item->name,
                    'expense_item_amt' => $oldItem['expense_item_amt'] ?? $item->amt,
                    'expense_item_file' => null,
                    'expense_item_purpose' => $oldItem['expense_item_purpose'] ?? $item->purpose,
                    'attachments' => $item->attachments ?? null,
                    'item_code' => $item->code,
                    'payment_request_code' => $payment_request->code,
                ];
            })->toArray();
        }
        else if ($oldItems !== null) {
            $this->itemArray = collect($oldItems)->map(function ($oldItem, $index) use ($itemsFromDB, $payment_request) {
                $fallback = $itemsFromDB->firstWhere('id', $oldItem['particular_id']);
                return [
                    'particular_id' => $oldItem['particular_id'] ?? ($fallback->id ?? null),
                    'expense_item' => $oldItem['expense_item'] ?? ($fallback->name ?? ''),
                    'expense_item_amt' => $oldItem['expense_item_amt'] ?? ($fallback->amt ?? null),
                    'expense_item_file' => null, // always null, file must be re-uploaded
                    'expense_item_purpose' => $oldItem['expense_item_purpose'] ?? ($fallback->purpose ?? ''),
                    'attachments' => $fallback->attachments ?? null,
                    'item_code' => $oldItem['item_code'] ?? ($fallback->code ?? null),
                    'payment_request_code' => $oldItem['payment_request_code'] ?? $payment_request->code,
                ];
            })->toArray();
        }

        $this->calculateTotals();
        $this->dispatch('selected_atc', value: $payment_request->tax_code_id);
    }

    #[On('addrowDefault')]
    public function addrowDefault()
    {
        // $this->resetValidation();
        $this->itemArray[] = [
            'particular_id' => null,
            'expense_item' => '',
            'expense_item_amt' => null,
            'expense_item_file' => null,
            'expense_item_purpose' => '',
            'attachments' => null,
            'item_code' => null,
            'payment_request_code' => null,
        ];
    }

    #[On('remove-item')]
    public function removeItem($index)
    {
        unset($this->itemArray[$index]);
        $this->itemArray = array_values($this->itemArray);
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $total = 0;
        foreach ($this->itemArray as $key => $item) {
            // Remove commas from 'unit_cost' string and convert it to float
            $item_amount = floatval(str_replace(',', '', $item['expense_item_amt']));
            $total += $item_amount;
        }
        $this->total = $total;
        $this->dispatch('amount-updated', total: $this->total);
    }

    public function updatedItemArray()
    {
        $this->calculateTotals();
    }

    public function render()
    {
        return view('livewire.outflows.payment-request.payment-request-item');
    }
}
