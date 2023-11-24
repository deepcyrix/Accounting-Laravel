<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Inflows\SalesOrder;

class OrderComponent extends Component
{

    public array $itemArray = [];
    public array $breakArray = [];

    public $total = 0;

    public function updatedItemArray($index)
    {
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $total = 0;
        foreach ($this->itemArray as $key => $item) {
            // Remove commas from 'unit_cost' string and convert it to float
            $unitCost = floatval(str_replace(',', '', $item['unit_cost']));
            $this->itemArray[$key]['subtotal'] = intval($item['quantity']) * $unitCost;
            $total += $this->itemArray[$key]['subtotal'];
        }
        $this->total = $total;

    }

    public function addBreakRow($index){
        $this->itemArray[$index]['breakdowns'][] = [
            "brk_desc" => "",
            "brk_qty" => ""
        ];
    }

    public function addrowDefault(){
        $newRow =[
            "item" => "",
            "description" => "",
            "quantity" => null,
            "unit_cost" => null,
            "subtotal" => null,
            "breakdowns" => [],
        ];
        $this->itemArray[] = $newRow;
        // foreach ($this->productsray as $item) {
        //     $this->total += $item["total"];
        // }
    }

    public function removeItem($index)
    {
        unset($this->itemArray[$index]);
        $this->itemArray = array_values($this->itemArray);
        $this->calculateTotals();
    }

    public function removeBreakRow($index,$break)
    {
        unset($this->itemArray[$index]['breakdowns'][$break]);
        // $this->itemArray[$index]['breakdowns'][] = array_values($this->itemArray[$index]['breakdowns'][]);
    }

    public function mount($orderId)
    {
        if ($orderId) {
            $order = SalesOrder::with('salesOrderItems','salesOrderItems.breakdowns')->findOrFail($orderId);
            $items = $order->salesOrderItems;
            foreach($items as $item)
            {
                $newArray = [
                    "id" => $item->id,
                    "item" => $item->item,
                    "description" => $item->description,
                    "quantity" => $item->qty,
                    "unit_cost" => $item->unit_cost,
                    "subtotal" => $item->amount,
                    "breakdowns" => [],
                ];
                foreach($item->breakdowns as $break){
                    $breaking = [
                        "id" => $break->id,
                        "brk_desc" => $break->description,
                        "brk_qty" => $break->qty
                    ];
                    array_push($newArray['breakdowns'], $breaking);
                }
                array_push($this->itemArray, $newArray);
            }
            // $this->itemArray = $items; // Assuming a relationship 'items' in the Order model
            $this->calculateTotals();
        }
        else{
            $newArray = [
                "item" => "",
                "description" => "",
                "quantity" => null,
                "unit_cost" => null,
                "subtotal" => null,
                "breakdowns" => [],
            ];
            array_push($this->itemArray, $newArray);
        }
    }

    public function render()
    {
        return view('livewire.order-component');
    }
}
