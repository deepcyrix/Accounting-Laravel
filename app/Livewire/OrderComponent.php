<?php

namespace App\Livewire;

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use Livewire\Component;

// Added for easier array manipulation

class OrderComponent extends Component
{
    public array $itemArray = [];

    public $total = 0;

    public $orderId;

    protected $listeners = [
        'remove-item' => 'removeItem',
        'product-item' => 'fetchDescription',
    ];

    protected $rules = [
        'itemArray.*.item_id' => 'required_if:list product-items,true|nullable',
        'itemArray.*.quantity' => 'required|numeric|min:1',
        'itemArray.*.unit_cost' => 'required|numeric|min:0',
        'itemArray.*.unit_cost_display' => 'required|min:0',
    ];

    public function mount($orderId = null)
    {
        if ($orderId) {
            $this->loadOrderData($orderId);
        } else {
            $this->addrowDefault();
        }
    }

    public function loadOrderData($orderId)
    {
        $order = SalesOrder::with('salesOrderItems', 'salesOrderItems.breakdowns')
            ->findOrFail($orderId);
        $this->itemArray = $order->salesOrderItems->map(function ($item) {
            return [
                'id' => $item->id,
                'item' => $item->item,
                'description' => $item->description,
                'quantity' => $item->qty,
                'unit_cost' => $item->unit_cost,
                'unit_cost_display' => $item->unit_cost,
                'subtotal' => $item->amount,
                'breakdowns' => $item->breakdowns->count() > 0 ?
                    $item->breakdowns->map(function ($breakdown) {
                        return [
                            'brk_desc' => $breakdown->description ?? '',
                            'brk_qty' => $breakdown->qty ?? '',
                        ];
                    })->toArray() : [],
                'item_id' => $item->item_id,
            ];
        })->toArray();

        $this->calculateTotals();
    }

    public function updatedItemArray()
    {
        $this->validate();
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

    // public function calculateTotals()
    // {
    //     $this->total = array_reduce($this->itemArray, function ($carry, $item) {
    //         dump($carry, $item, $this->itemArray, $item['quantity'] * $item['unit_cost']);
    //         return $carry + ($item['quantity'] * $item['unit_cost']);
    //     }, 0);
    // }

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

    public function addrowDefault()
    {
        $this->itemArray[] = [
            'item' => '',
            'description' => '',
            'quantity' => 1,
            'unit_cost' => 0,
            'unit_cost_display' => 0,
            'subtotal' => 0,
            'breakdowns' => [],
            'item_id' => null,
        ];
    }

    public function fetchDescription($id, $index)
    {
        $this->itemArray[$index]['breakdowns'] = [];
        // $decipher = $id;
        $product = ProductItem::findOrFail($id);
        // $product = ProductItem::where('code', $decipher)->first();
        $this->itemArray[$index] = array_merge($this->itemArray[$index], [
            'item' => $product->name,
            'description' => $product->description,
            'quantity' => $product->duration,
            'unit_cost' => $product->amount,
            'unit_cost_display' => number_format($product->amount, 2, '.', ','),
            'subtotal' => $product->duration * $product->amount,
            'breakdowns' => $product->breakdowns->count() > 0 ?
                $product->breakdowns->map(function ($breakdown) {
                    return [
                        'brk_desc' => $breakdown->description ?? '',
                        'brk_qty' => $breakdown->qty ?? '',
                    ];
                })->toArray() : [],
            'item_id' => $product->id,
        ]);

        $this->calculateTotals();
        $this->dispatch('fetch_input', $index);
        $this->updatedItemArray($index);
    }

    public function removeItem($index)
    {
        unset($this->itemArray[$index]);
        $this->itemArray = array_values($this->itemArray);
        $this->calculateTotals();
    }

    public function addBreakRow($index)
    {
        $this->itemArray[$index]['breakdowns'][] = [
            'brk_desc' => '',
            'brk_qty' => '',
        ];
    }

    public function removeBreakRow($index, $breakIndex)
    {
        unset($this->itemArray[$index]['breakdowns'][$breakIndex]);
        $this->itemArray[$index]['breakdowns'] = array_values($this->itemArray[$index]['breakdowns']);
    }

    public function render()
    {
        $options = ProductItem::organizationWide()->select(['name','code', 'id'])->get();
        $this->dispatch('initselect');

        return view('livewire.order-component', compact('options'));
    }
}
