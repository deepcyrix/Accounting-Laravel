<?php

namespace App\Livewire\Outflows\PaymentRequest;

use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectCashAdvance;
use Livewire\Component;

class LinkNewAdvance extends Component
{
    public $type;
    public PaymentRequest $paymentRequest;

    public function mount($type, PaymentRequest $paymentRequest)
    {
        $this->type = $type;
        $this->paymentRequest = $paymentRequest;
    }

    public function render()
    {
        if ($this->type == 'ca') {
            $advances = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status){
                $query_status->where('name', 'uploaded');
            })
            ->whereNull('payment_request_id')->get();
        } else if ($this->type == 'pca') {
            $advances = ProjectCashAdvance::organizationWide()
                ->whereHas('latestStatus', function ($query_status){
                    $query_status->where('name', 'uploaded');
                })
                ->whereNull('payment_request_id')->get();
        } else {
            $advances = collect([]);
        }

        return view('livewire.outflows.payment-request.link-new-advance', [
            'advances' => $advances
        ]);
    }
}
