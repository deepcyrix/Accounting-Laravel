<?php

namespace App\Http\Livewire;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use Livewire\Component;

class PBIRepeater extends Component
{
    public array $itemArray = [];

    public $total = 0;

    public function mount()
    {
        $newArray = [
            'item' => '',
            'vat_type' => "",
            'description' => '',
            'amount' => 0.00,
            'unit_cost' => null,
            'unit_cost_display' => null,
            'subtotal' => null,
            'breakdowns' => [],
        ];
        array_push($this->itemArray, $newArray);
    }

    public function render()
    {
        return view('livewire.p-b-i-repeater');
    }
}
