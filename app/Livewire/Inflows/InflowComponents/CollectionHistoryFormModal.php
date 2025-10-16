<?php

namespace App\Livewire\Inflows\InflowComponents;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;

class CollectionHistoryFormModal extends Component
{
    public $module;
    public $invoice;
    public $cipher;

    // form fields
    public $date;
    public $amount_entered;

    // computed values
    public $amount_paid = 0;
    public $credit = 0;
    public $payment_status;

    // cached invoice totals
    public $balance;
    public $increase_balance;
    public $decrease_balance;
    public $ptd;

    public $receipts;

    public $selected_receipt_id = null;
    public $amount_to_allocate = null;
    public $is_readonly = false;


    public function mount($module, Invoice $invoice, $cipher, $ptd = 0)
    {
        $this->module = $module;
        $this->invoice = $invoice;
        $this->cipher = $cipher;

        $this->date = now()->toDateString();
        $this->dispatch('updateDate',$this->date);

        $this->balance = $invoice->tax_code_id ? ($invoice->total_lewt ?? 0) : ($invoice->total ?? 0);
        $this->increase_balance = $invoice->total_increase ?? 0;
        $this->decrease_balance = $invoice->total_decrease ?? 0;
        $this->ptd = $ptd;

        $this->receipts = AcknowledgementReceipt::organizationWide()
            // ->select(['id', 'project_id', 'code'])
            ->with('histories')
            ->withSum('histories as allocated_sum', 'acknowledgement_receipt_collection_history.amount')
            ->whereHas('latestStatus', fn($q) => $q->whereIn('name', ['Received']))
            ->whereHas('project', function($query) use($invoice) {
                $query->where('project_id', $invoice->project_id);
            })
            ->get()
            ->map(function ($receipt) {
                $allocated = $receipt->allocated_sum ?? 0;
                $receipt->remaining_amount = round($receipt->amount - $allocated, 2);
                return $receipt;
            })
            ->filter(function($receipt) {
                return $receipt->remaining_amount > 0;
            });
    }

    public function updatedSelectedReceiptId($value)
    {
        if ($value) {
            $receipt = AcknowledgementReceipt::organizationWide()
                ->withSum('histories as allocated_sum', 'acknowledgement_receipt_collection_history.amount')
                ->find($value);

            if ($receipt) {
                $allocated = $receipt->allocated_sum ?? 0;
                $remaining = round($receipt->amount - $allocated, 2);
                // Automatically set amount to allocate = receipt amount
                $this->amount_to_allocate = number_format($remaining, 2, '.', ',');
                $this->dispatch('update_amount_to_allocate', $remaining);
                $this->is_readonly = true;
            }
        } else {
            // Reset state if cleared
            $this->is_readonly = false;
            $this->amount_to_allocate = null;
            $this->amount_entered = null;
            $this->dispatch('update_amount_to_allocate', $this->amount_entered);
        }
    }

    #[On('update_amount_to_allocate')]
    public function updatedAmountToAllocate($value)
    {
        if ($value) {
            $this->amount_entered = $value;
            $this->dispatch('update_amount_entered', $value);
        }
        else {
            $this->amount_entered = null;
            $this->dispatch('update_amount_entered', $value);
        }
    }

    #[On('update_amount_entered')]
    public function updatedAmountEntered($value)
    {
        $entered = (float) str_replace(',', '', $value);
        $balanceLeft = $this->balance + $this->increase_balance;
        $overall = $entered + $this->ptd + $this->decrease_balance;

        $amount = $entered;
        $credit = 0;

        if ($overall > $balanceLeft) {
            $amount = $balanceLeft - $this->ptd - $this->decrease_balance;
            $credit = $overall - $balanceLeft;
        }

        $this->amount_paid = round($amount, 2);
        $this->credit = round($credit, 2);
        $this->dispatch('render_select2');
    }

    #[On('updateDate')]
    public function updatedDate($value)
    {
        $dueDate = $this->invoice->due_date ?? now();
        $selectedDate = Carbon::parse($value);

        if ($selectedDate->lt($dueDate)) {
            $this->payment_status = 'early';
        } elseif ($selectedDate->eq($dueDate)) {
            $this->payment_status = 'on-time';
        } else {
            $this->payment_status = 'overdue';
        }

        $this->dispatch('render_select2');
    }

    public function render()
    {
        return view('livewire.inflows.inflow-components.collection-history-form-modal', [
            'receipts' => $this->receipts,
        ]);
    }
}
