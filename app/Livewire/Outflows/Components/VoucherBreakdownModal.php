<?php

namespace App\Livewire\Outflows\Components;

use App\Models\Outflows\CashVoucher;
use Livewire\Attributes\On;
use Livewire\Component;

class VoucherBreakdownModal extends Component
{
    public $item_id;
    public $voucher = null;
    public $paymentRequests = [];
    public $loaded = false;

    public $modelClass;

    public function mount($item_id = null, $modelClass = null)
    {
        $this->item_id = $item_id;
        $this->modelClass = $modelClass;

        if ($this->item_id) {
            $this->fetchData();
            return;
        }

        $this->voucher = null;
        $this->paymentRequests = collect();
        $this->loaded = true;
    }

    #[On('loadBreakdownModal')]
    public function loadBreakdown($item_id)
    {
        $this->item_id = $item_id;
        $this->fetchData();
    }

    protected function fetchData()
    {
        if (!$this->item_id || !$this->modelClass) {
            $this->voucher = null;
            $this->paymentRequests = collect();
            $this->loaded = true;
            return;
        }

        $voucher = $this->modelClass::with(['payee', 'paymentRequests.payee', 'paymentRequests.latestStatus'])
            ->find($this->item_id);

        if (!$voucher) {
            $this->voucher = null;
            $this->paymentRequests = collect();
            $this->loaded = true;
            return;
        }



        $this->voucher = $voucher;
        $this->paymentRequests = $voucher->paymentRequests;
        $this->loaded = true;
    }

    public function render()
    {
        return view('livewire.outflows.components.voucher-breakdown-modal');
    }
}
