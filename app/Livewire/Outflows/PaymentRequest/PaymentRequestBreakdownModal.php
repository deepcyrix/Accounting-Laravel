<?php

namespace App\Livewire\Outflows\PaymentRequest;

use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * PaymentRequestBreakdownModal Component
 *
 * Livewire component for displaying payment request breakdown in a modal.
 * Variant of PaymentRequestBreakdown optimized for modal display.
 */
class PaymentRequestBreakdownModal extends Component
{

    public $item_id;
    public $paymentRequest = null;
    public $vouchers = [];
    public $loaded = false;

    /**
     * Mount the component with initial data
     */
    public function mount(
        $item_id,
    ) {
        $this->item_id = $item_id;

        // Auto-fetch data on mount for modal
        $this->fetchData();
    }

    /**
     * Listen for modal trigger event and load breakdown
     */
    #[On('loadBreakdownModal.{item_id}')]
    public function loadBreakdown($item_id)
    {
        $this->item_id = $item_id;
        $this->fetchData();
    }

    /**
     * Fetch payment request data and vouchers
     */
    public function fetchData()
    {
        $paymentRequest = PaymentRequest::find($this->item_id);

        if (!$paymentRequest) {
            $this->vouchers = [];
            $this->paymentRequest = null;
            $this->loaded = true;
            return;
        }

        $this->paymentRequest = $paymentRequest;

        // Collect all vouchers from all relationships
        $allVouchers = collect();

        // Add each type of voucher
        if ($paymentRequest->checkVouchers->isNotEmpty()) {
            $allVouchers = $allVouchers->concat($paymentRequest->checkVouchers);
        }

        if ($paymentRequest->cashVouchers->isNotEmpty()) {
            $allVouchers = $allVouchers->concat($paymentRequest->cashVouchers);
        }

        if ($paymentRequest->pettyCashVouchers->isNotEmpty()) {
            $allVouchers = $allVouchers->concat($paymentRequest->pettyCashVouchers);
        }

        if ($paymentRequest->telexVouchers->isNotEmpty()) {
            $allVouchers = $allVouchers->concat($paymentRequest->telexVouchers);
        }

        if ($paymentRequest->disbursementVouchers->isNotEmpty()) {
            $allVouchers = $allVouchers->concat($paymentRequest->disbursementVouchers);
        }

        // Filter by date range if provided
        // if ($startDate && $endDate) {
        //     $allVouchers = $allVouchers->filter(function ($voucher) use ($startDate, $endDate) {
        //         $voucherDate = Carbon::parse($voucher->date);
        //         return $voucherDate >= $startDate && $voucherDate <= $endDate;
        //     });
        // }

        $this->vouchers = $allVouchers;

        $this->loaded = true;
    }

    /**
     * Close modal from component
     */
    public function closeModal()
    {
        $this->dispatch('closeBreakdownModal');
    }

    public function render()
    {
        return view('livewire.outflows.payment-request.payment-request-breakdown-modal');
    }
}
