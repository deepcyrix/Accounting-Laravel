<?php

namespace App\Http\Livewire;

use Livewire\Component;

class OrderComponent extends Component
{
    //Item Rows
    // public $items = [
    //     ['quantity' => 0, 'unit_cost' => 0],
    //     // Add more initial items if needed
    // ];
    public array $itemArray = [];
    public array $breakArray = [];

    public $total = 0;

    public function updatedItemArray($index)
    {
        // $total = 0;
        // foreach ($this->items as $key => $item) {
        //     $total += intval($item['quantity']) * floatval($item['unit_cost']);
        // }
        // $this->total = $total;
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $total = 0;
        foreach ($this->itemArray as $key => $item) {
            $this->itemArray[$key]['subtotal'] = intval($item['quantity']) * floatval($item['unit_cost']);
            $total += $this->itemArray[$key]['subtotal'];
        }
        $this->total = $total;

    }

    public function addBreakRow($index){
        $this->itemArray[$index]['breakdowns'][] = [
            "description" => "",
            "quantity" => ""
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

    public function render()
    {
        return view('livewire.order-component');
    }
}
