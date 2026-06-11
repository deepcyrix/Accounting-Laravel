<?php

namespace App\Livewire\Reports\PaymentListing;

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
    public $startDate = null;
    public $endDate = null;
    public $vouchers = [];
    public $loaded = false;
    public $dateRanges = [];
    public $validRanges = [];
    public $period = null;
    public $paymentListings = [];
    public $paymentRequest = null;

    /**
     * Mount the component with initial data
     */
    public function mount(
        $item_id,
        $startDate = null,
        $endDate = null,
        $dateRanges = [],
        $validRanges = [],
        $period = null
    ) {
        $this->item_id = $item_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->dateRanges = $dateRanges;
        $this->validRanges = $validRanges;
        $this->period = $period;

        // Auto-fetch data on mount for modal
        $this->fetchData();
    }

    /**
     * Listen for modal trigger event and load breakdown
     */
    #[On('loadBreakdownModal.{item_id}')]
    public function loadBreakdown($item_id, $startDate, $endDate)
    {
        $this->item_id = $item_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->fetchData();
    }

    /**
     * Fetch payment request data and vouchers
     */
    public function fetchData()
    {
        $paymentRequest = PaymentRequest::find($this->item_id);
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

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
        if ($startDate && $endDate) {
            $allVouchers = $allVouchers->filter(function ($voucher) use ($startDate, $endDate) {
                $voucherDate = Carbon::parse($voucher->date);
                return $voucherDate >= $startDate && $voucherDate <= $endDate;
            });
        }

        $this->vouchers = $allVouchers;
        $payment_listings = [];

        foreach ($this->vouchers as $voucher) {
            $payment_listings[$voucher->code] = [];
            foreach ($this->validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

                $voucherDate = Carbon::parse($voucher->date);

                // Check if voucher date falls within the range
                if ($voucherDate->between($timeStampStart, $timeStampEnd)) {
                    $amount = $voucher->pivot->amount ?? 0;
                    $ewt = $voucher->ewt ?? 0;
                    $payment_listings[$voucher->code][$range['end_date']] = $amount - $ewt;
                } else {
                    $payment_listings[$voucher->code][$range['end_date']] = 0;
                }
            }
        }

        $this->paymentListings = $payment_listings;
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
        return view('livewire.reports.payment-listing.payment-request-breakdown-modal');
    }
}
