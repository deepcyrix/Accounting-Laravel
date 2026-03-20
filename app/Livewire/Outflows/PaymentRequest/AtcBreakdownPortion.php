<?php

namespace App\Livewire\Outflows\PaymentRequest;

use App\Models\Outflows\PaymentRequest; 
use App\Models\TaxCode;
use Livewire\Component;
use Livewire\Attributes\On;

class AtcBreakdownPortion extends Component
{
    public $atcCode;
    public $form_type;
    public $payment_request_id;
    public $totalAmount = 0;
    public $ewt = null;
    public $totalLessWithheld = null;

    public function mount($form_type, $payment_request_id = null, $totalAmount = null)
    {
        $this->form_type = $form_type;
        $this->payment_request_id = $payment_request_id;
        $this->totalAmount = $totalAmount;
    }

    #[On('amount-updated')]
    public function updateTotal($total)
    {
        $this->skipRender();
        $this->totalAmount = $total;
        // $this->recalculate();
    }

    #[On('selected_atc')]
    public function selectedAtc($value)
    {
        $this->skipRender();
        $this->atcCode = $value;
        // $this->recalculate();
    }

    protected function recalculate()
    {
        if (!$this->atcCode || !$this->totalAmount) {
            $this->ewt = null;
            $this->totalLessWithheld = null;

            $this->dispatch('fetch_computation', [
                'ewt' => $this->ewt,
                'totalLessWithheld' => $this->totalLessWithheld,
                'sample' => $this->totalAmount,
                'atc_code' => $this->atcCode
            ]);

            return;
        }

        $tax = TaxCode::find($this->atcCode);
        if ($tax) {
            $rate = floatval($tax->rate ?? 0);
            $this->ewt = ($rate / 100) * $this->totalAmount;
            $this->totalLessWithheld = $this->totalAmount - $this->ewt;
        }

        $this->dispatch('fetch_computation', [
            'ewt' => $this->ewt,
            'totalLessWithheld' => $this->totalLessWithheld,
            'atc_code' => $this->atcCode
        ]);
    }

    public function render()
    {
        $payment_request = null;
        if ($this->payment_request_id) {
            $payment_request = PaymentRequest::find($this->payment_request_id);
        }

        $taxCodeOptions = TaxCode::orderBy('code')
            ->get()
            ->mapWithKeys(fn($t) => [$t->id => $t->code. ' :' . $t->rate . ''])
            ->toArray();

        return view('livewire.outflows.payment-request.atc-breakdown-portion', [
            'taxCodeOptions'  => $taxCodeOptions,
            'payment_request' => $payment_request,
        ]);
    }
}