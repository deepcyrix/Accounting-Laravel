<?php

namespace App\Http\Livewire;

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use Livewire\Component;

class OrderComponent extends Component
{
    protected $listeners = [
        'removeItem'=> 'removeItem',
        'productItem' => 'fetchDescription',
    ];
    public array $itemArray = [];
    public array $breakArray = [];
    public $orderId;
    public $category;

    public $total = 0;

    public function updatedItemArray($index)
    {
        $this->formatUnitCost();
        $this->calculateTotals();
    }

    public function formatUnitCost()
    {
        foreach ($this->itemArray as $key => $item) {
            // Remove commas from 'unit_cost' string and convert it to float
            $unitCost = floatval(str_replace(',', '', $item['unit_cost_display']));
            $this->itemArray[$key]['unit_cost'] = $unitCost;

            // FOR SECOND VARIANT NOT USING MASKEDINPUT
            // // Format the 'unit_cost' with commas
            // $formattedUnitCost = $unitCost ? number_format($unitCost, 2, '.', ',') : null;
            // $this->itemArray[$key]['unit_cost_display'] = $formattedUnitCost;
        }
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

    public function addBreakRow($index)
    {
        $this->itemArray[$index]['breakdowns'][] = [
            'brk_desc' => '',
            'brk_qty' => '',
        ];
    }

    public function addrowDefault()
    {
        $newRow = [
            'item' => '',
            'description' => '',
            'quantity' => null,
            'unit_cost' => null,
            'unit_cost_display' => null,
            'subtotal' => null,
            'breakdowns' => [],
        ];
        $this->itemArray[] = $newRow;
        $this->emit('select2Initialized');
    }

    public function fetchDescription($id, $index)
    {
        if($this->category == 'sales'){
            $product = ProductItem::findOrFail($id);
        }
        else
        {
            $product = ServiceItem::findOrFail($id);
        }
        if ($product) {
            $response = [
                'itemId' => $product->id,
                'itemText' => $product->name,
                'description' => $product->description,
                'vat_type' => $product->vat_type,
                'quantity' => $product->duration,
                'unit' => $product->unit,
                'amount' => $product->amount,
                'breakdowns' => $product->breakdowns->count() > 0 ? $product->breakdowns->map(function ($breakdown) {
                    return [
                        'brk_desc' => $breakdown->description ?? '',
                        'brk_qty' => $breakdown->qty ?? '',
                    ];
                })->toArray() : [],
            ];
            $this->itemArray[$index]['item'] = $response['itemText'];
            $this->itemArray[$index]['quantity'] = $response['quantity'];
            $this->itemArray[$index]['unit_cost_display'] = $response['amount'];
            $this->itemArray[$index]['description'] = $response['description'];
            $this->itemArray[$index]['breakdowns'] = $response['breakdowns'];
            //FIRST VARIANT: Manually emit an event
            $this->emit('fetch_input', $index);
            $this->updatedItemArray($index);
        }
    }

    public function removeItem($index)
    {
        unset($this->itemArray[$index]);
        $this->itemArray = array_values($this->itemArray);
        $this->calculateTotals();
    }

    public function removeBreakRow($index, $break)
    {
        unset($this->itemArray[$index]['breakdowns'][$break]);
        // $this->itemArray[$index]['breakdowns'][] = array_values($this->itemArray[$index]['breakdowns'][]);
    }

    public function mount($orderId)
    {
        if ($orderId) {
            if($this->category == 'sales'){
                $order = SalesOrder::with('salesOrderItems', 'salesOrderItems.breakdowns')->findOrFail($orderId);
                $items = $order->salesOrderItems;
            }
            else{
                $order = SalesOrder::with('salesOrderItems', 'salesOrderItems.breakdowns')->findOrFail($orderId);
                $items = $order->salesOrderItems;
            }
            
            foreach ($items as $item) {
                $newArray = [
                    'id' => $item->id,
                    'item' => $item->item,
                    'description' => $item->description,
                    'quantity' => $item->qty,
                    'unit_cost' => $item->unit_cost,
                    'unit_cost_display' => $item->unit_cost,
                    'subtotal' => $item->amount,
                    'breakdowns' => [],
                ];
                foreach ($item->breakdowns as $break) {
                    $breaking = [
                        'id' => $break->id,
                        'brk_desc' => $break->description,
                        'brk_qty' => $break->qty,
                    ];
                    array_push($newArray['breakdowns'], $breaking);
                }
                array_push($this->itemArray, $newArray);
            }
            // $this->itemArray = $items; // Assuming a relationship 'items' in the Order model
            $this->calculateTotals();

            return;
        }
        if ($soLines = old('so_lines')) {
            $this->itemArray = json_decode($soLines, true);

            return;
        }

        $newArray = [
            'item' => '',
            'description' => '',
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
        $options = ProductItem::organizationWide()->get();
        $formattedOptions = [];
        if($this->category == 'services'){
            $options = ServiceItem::organizationWide()->get();
        }
        else{
            $options = ProductItem::organizationWide()->get();
        }
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => $option->id,
                'text' => $option->name,
            ];
        }

        return view('livewire.order-component', compact('formattedOptions'));
    }
}
