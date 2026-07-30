<?php

namespace App\Livewire\Outflows\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class VoucherParticularModal extends Component
{
    public $item_id;
    public $voucher = null;
    public $items = [];
    public $loaded = false;

    public $modelClass;
    public $itemRelation = 'voucherItems';

    public function mount($item_id = null, $modelClass = null, $itemRelation = 'voucherItems')
    {
        $this->item_id = $item_id;
        $this->modelClass = $modelClass;
        $this->itemRelation = $itemRelation ?: 'voucherItems';

        if ($this->item_id) {
            $this->fetchData();
            return;
        }

        $this->voucher = null;
        $this->items = collect();
        $this->loaded = true;
    }

    #[On('loadParticularModal')]
    public function loadParticular($item_id)
    {
        $this->item_id = $item_id;
        $this->fetchData();
    }

    protected function fetchData()
    {
        if (!$this->item_id || !$this->modelClass) {
            $this->voucher = null;
            $this->items = collect();
            $this->loaded = true;
            return;
        }

        $voucher = $this->modelClass::with(['payee', $this->itemRelation])
            ->find($this->item_id);

        if (!$voucher) {
            $this->voucher = null;
            $this->items = collect();
            $this->loaded = true;
            return;
        }

        $this->voucher = $voucher;
        $this->items = $voucher->getRelationValue($this->itemRelation) ?: collect();
        $this->loaded = true;
    }

    public function render()
    {
        return view('livewire.outflows.components.voucher-particular-modal');
    }
}
