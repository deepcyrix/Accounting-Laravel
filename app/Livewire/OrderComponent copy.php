<?php

namespace App\Livewire;

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use Livewire\Component;
use Illuminate\Support\Arr;

class OrderComponent extends Component
{
    protected $listeners = [
        'remove-item'=> 'removeItem',
        'product-item' => 'fetchDescription',
    ];
    public array $itemArray = [];
    public array $breakArray = [];
    public $orderId;

    public $total = 0;

    public function updateOrder($items)
    {
        // This method is called by the wire:sortable directive
        $this->itemArray = $items;
        $this->calculateTotals(); // Recalculate totals after reordering
    }

    public function updatedItemArray($value, $key)
    {
        // Determine the updated item's index and property name
        [$itemIndex, $propertyName] = explode('.', $key, 3); // Limit to 3 parts
        $itemIndex = (int) $itemIndex; // Ensure the index is an integer

        // Apply formatting and calculations ONLY for specific property updates
        if (in_array($propertyName, ['quantity', 'unit_cost_display'])) {
            $this->formatUnitCost($itemIndex);
            $this->calculateTotals();
        }
    }

    public function formatUnitCost($index) // Accepts index as a parameter
    {
        $unitCost = floatval(str_replace(',', '', $this->itemArray[$index]['unit_cost_display']));
        $this->itemArray[$index]['unit_cost'] = $unitCost;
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
            'item_id' => null,
        ];
        $this->itemArray[] = $newRow;
        $this->dispatch('select2-initialized');
    }

    public function fetchDescription($id, $index)
    {
        $product = ProductItem::findOrFail($id);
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
            $this->itemArray[$index]['item_id'] = $response['itemId'];
            $this->itemArray[$index]['quantity'] = $response['quantity'];
            $this->itemArray[$index]['unit_cost_display'] = $response['amount'];
            $this->itemArray[$index]['description'] = $response['description'];
            $this->itemArray[$index]['breakdowns'] = $response['breakdowns'];
            //FIRST VARIANT: Manually emit an event
            $this->dispatch('fetch-input', $index);
            $this->updatedItemArray($index);
        }
    }

    public function removeItem($itemId)
    {
        unset($this->itemArray[$itemId]);
        // $this->itemArray = array_values($this->itemArray);
        $this->itemArray = array_filter($this->itemArray, function ($item) use ($itemId) {
            return $item['item_id'] !== $itemId;
        });

        $this->calculateTotals();
    }

    public function removeBreakRow($index, $break)
    {
        unset($this->itemArray[$index]['breakdowns'][$break]);
    }

    public function mount($orderId)
    {
        if ($orderId) {
            $order = SalesOrder::with('salesOrderItems', 'salesOrderItems.breakdowns')->findOrFail($orderId);
            $items = $order->salesOrderItems;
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
                    'item_id' => $item->item_id,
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
            'item_id' => null,
        ];
        array_push($this->itemArray, $newArray);
    }

    public function render()
    {
        $options = ProductItem::organizationWide()->get();
        $formattedOptions = $options->map(function ($option) {
            return ['id' => $option->id, 'text' => $option->name];
        })->toArray(); // Modern collection syntax

        return view('livewire.order-component', compact('formattedOptions'));
    }
}
