<?php

namespace App\Http\Livewire;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\ServiceItem;
use App\Models\Inflows\ContractTerm;
use Livewire\Component;

class PBIRepeater extends Component
{
    public array $itemArray = [];

    public $termArray = [];

    public $total = 0;

    public function updatedItemArray($value,$index)
    {
        $nestedData = explode(".", $index);
        // $this->autoFill($nestedData[0]);
        $this->dispatch('item-update', value: $this->itemArray[$nestedData[0]]['unit_cost'], type: $this->itemArray[$nestedData[0]]['vat_type']);
        // $this->formatUnitCost();
        // $this->calculateTotals();
    }

    public function autoFill($index)
    {
        $selectedItem = $this->itemArray[$index]['itemText'];
        $selectedTerm = $this->itemArray[$index]['percentage'];
        // Fetch corresponding data based on the selected item
        $serviceItem = ServiceItem::find($selectedItem);
        $term = ContractTerm::find($selectedTerm);
        if($serviceItem){
            $breakdowns = $serviceItem->breakdowns;
            $project = $serviceItem->project;
            $this->itemArray[$index]['breakdowns'] = [];
            foreach($breakdowns as $break){
                $this->itemArray[$index]['breakdowns'][] = [
                    'brk_desc' => $break->description,
                    'brk_qty' => $break->qty,
                ];
            }

            $this->itemArray[$index]['item'] = $serviceItem->name;
            $this->itemArray[$index]['description'] = $serviceItem->description;
            $this->itemArray[$index]['vat_type'] = $serviceItem->vat_type;
            $this->itemArray[$index]['amount'] = $project->amount;
            $this->itemArray[$index]['unit_cost_display'] = $term?->amount;
            $this->itemArray[$index]['unit_cost'] = $term?->amount;
            $this->itemArray[$index]['subtotal'] = $term?->amount;
            $this->itemArray[$index]['quantity'] = $term?->percentage;
            $this->termArray = $project->terms;

            $this->dispatch('item-update', value: $term?->amount, type: $this->itemArray[$index]['vat_type']);
        }
    }

    public function addBreakRow($index)
    {
        $this->itemArray[$index]['breakdowns'][] = [
            'brk_desc' => '',
            'brk_qty' => '',
        ];
    }

    public function removeBreakRow($index, $break)
    {
        unset($this->itemArray[$index]['breakdowns'][$break]);
    }

    public function mount()
    {
        $newArray = [
            'item' => '',
            'itemText' => '',
            'vat_type' => "",
            'description' => '',
            'amount' => 0.00,
            'percentage' => null,
            'quantity' => null,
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
