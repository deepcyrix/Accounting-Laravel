<?php
namespace App\Livewire;

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use Livewire\Component;
use Illuminate\Support\Arr; // Added for easier array manipulation

class OrderComponent extends Component
{
    public array $itemArray = [];
    public $total = 0;
    public $orderId;

    protected $listeners = [
        'remove-item'=> 'removeItem',
        'product-item' => 'fetchDescription',
    ];

    protected $rules = [
        'itemArray.*.item_id' => 'required',
        'itemArray.*.quantity' => 'required|numeric|min:1',
        'itemArray.*.unit_cost' => 'required|numeric|min:0',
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
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $this->total = array_reduce($this->itemArray, function ($carry, $item) {
            return $carry + ($item['quantity'] * $item['unit_cost']);
        }, 0);
    }

    public function addrowDefault()
    {
        $this->itemArray[] = [
            'item' => '',
            'description' => '',
            'quantity' => 1,
            'unit_cost' => 0,
            'subtotal' => 0,
            'breakdowns' => [],
            'item_id' => null,
        ];
        $this->dispatch('select2-initialized');
    }

    public function fetchDescription($id, $index)
    {
        $this->itemArray[$index]['breakdowns'] = [];
        $product = ProductItem::findOrFail($id);
        $this->itemArray[$index] = array_merge($this->itemArray[$index], [
            'item' => $product->name,
            'description' => $product->description,
            'quantity' => $product->duration,
            'unit_cost' => $product->amount,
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
        // $this->dispatch('fetch-input', $index);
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
        $options = ProductItem::organizationWide()->pluck('name', 'id');
        return view('livewire.order-component', compact('options'));
    }
}
