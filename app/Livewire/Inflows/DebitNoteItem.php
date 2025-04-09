<?php

namespace App\Livewire\Inflows;

use App\Models\Inflows\DebitNote;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\ServiceItem;
use Livewire\Component;
use Livewire\Attributes\On;

class DebitNoteItem extends Component
{

    public string $category;

    public $total = 0;

    public array $itemArray = [[
        'item' => '',
        'description' => '',
        'quantity' => 1,
        'unit_cost' => 0,
        'unit_cost_display' => 0,
        'subtotal' => 0,
        'breakdowns' => [],
        'item_id' => null,
    ]];

    public function prepareForValidation($attributes):array
    {
        foreach($attributes['itemArray'] as $key => $item) {
            $unitCost = floatval(str_replace(',', '', $item['unit_cost']));
            $attributes['itemArray'][$key]['unit_cost'] = $unitCost;
        } 
        return $attributes;

    }

    public function rules()
    {
        return [
            'itemArray.*.item_id' => 'nullable',
            'itemArray.*.description' => 'required|string|max:255',
            'itemArray.*.quantity' => 'required|numeric|min:1',
            'itemArray.*.unit_cost' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99|min:0',
            'itemArray.*.unit_cost_display' => 'required|min:0',
        ];
    }

    public function messages()
    {
        return [
            'itemArray.*.item_id.nullable' => 'The item ID is optional.',
            
            'itemArray.*.description.required' => 'The description field is required for each item.',
            'itemArray.*.description.string' => 'The description must be a valid text string.',
            'itemArray.*.description.max' => 'The description must not exceed 255 characters.',
    
            'itemArray.*.quantity.required' => 'The quantity is required for each item.',
            'itemArray.*.quantity.numeric' => 'The quantity must be a valid number.',
            'itemArray.*.quantity.min' => 'The quantity must be at least 1.',
    
            'itemArray.*.unit_cost.required' => 'The unit cost is required for each item.',
            'itemArray.*.unit_cost.numeric' => 'The unit cost must be a valid number.',
            'itemArray.*.unit_cost.regex' => 'Unit Cost field invalid format. (use XX.XX format)',
            'itemArray.*.unit_cost.min' => 'The unit cost must be at least 0.',
    
            'itemArray.*.unit_cost_display.required' => 'The unit cost is required for each item.',
            'itemArray.*.unit_cost_display.min' => 'The unit cost must be at least 0.',
            // 'itemArray.*.unit_cost_display.regex' => 'Unit Cost field invalid format. (use XX.XX format)',
        ];
    }

    public function mount($category, $debit_note_id = null)
    {
        $this->category = $category;
        if ($repeater_debit_items = old('repeater_debit_items')) {
            $this->itemArray = json_decode($repeater_debit_items, true);
            $this->calculateTotals();
            return;
        }
        else if ($debit_note_id) {
            $this->loadDebitItemData($debit_note_id);
        }
    }

    public function loadDebitItemData($debit_note_id)
    {
        $debit_note = DebitNote::with('debitItems')
            ->findOrFail($debit_note_id);
        $this->itemArray = $debit_note->debitItems->map(function ($item) {
            return [
                'id' => $item->id,
                'item' => $item->item,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit_cost' => $item->unit_cost,
                'unit_cost_display' => $item->unit_cost,
                'subtotal' => $item->total,
                'item_id' => $item->item_id,
            ];
        })->toArray();

        $this->calculateTotals();
    }

    public function addrowDefault()
    {
        $this->resetValidation();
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

    #[On('remove-item')] 
    public function removeItem($index)
    {
        $this->resetValidation();
        unset($this->itemArray[$index]);
        $this->itemArray = array_values($this->itemArray);
        $this->calculateTotals();
    }

    #[On('fetch-description')]
    public function fetchDescription($id, $index)
    {
        $this->itemArray[$index]['breakdowns'] = [];
        if ($id == 'na-selected') {
            $this->resetValidation();
            $this->itemArray[$index] = array_merge($this->itemArray[$index], [
                'item' => 'na-selected',
                'item_id' => null,
            ]);
            return;
        }
        // $decipher = $id;
        switch($this->category){
            case 'sales':
                $product = ProductItem::findOrFail($id);
                break;
            case 'service':
                $product = ServiceItem::findOrFail($id);
                break;
            default:
                $product = ProductItem::findOrFail($id);
        }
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

    public function render()
    {
        switch($this->category){
            case 'sales':
                $options = ProductItem::organizationWide()->select(['name','code', 'id'])->get();
                break;
            case 'service':
                $options = ServiceItem::organizationWide()->select(['name','code', 'id'])->get();
                break;
            case 'progress-billing':
                $options = [];
                break;
            default:
                $options = ProductItem::organizationWide()->select(['name','code', 'id'])->get();
        }

        return view('livewire.inflows.debit-note-item',[
            'options' => $options,
        ]);
    }
}
