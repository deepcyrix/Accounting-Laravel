<?php

namespace App\Livewire\Inflows\OtherInflows;

use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowPeriod;
use Livewire\Component;

class InflowBreakdown extends Component
{
    public array $itemArray = [];

    public $total = 0;

    protected $listeners = [
        'remove-item' => 'removeItem',
        // 'product-item' => 'fetchDescription',
    ];

    public function prepareForValidation($attributes):array
    {
        foreach($attributes['itemArray'] as $key => $item) {
            $unitCost = floatval(str_replace(',', '', $item['expected_amt']));
            $attributes['itemArray'][$key]['expected_amt'] = $unitCost;
        } 
        return $attributes;

    }

    public function rules()
    {
        return [
            'itemArray.*.inflow_item' => 'required|string|max:255',
            'itemArray.*.expected_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99|min:0',
        ];
    }

    public function mount($other_inflow_id = null)
    {
        if ($brk_lines = old('brk_lines')) {
            $this->itemArray = json_decode($brk_lines, true);
            $this->calculateTotals();
        }
        else if ($other_inflow_id) {
            $this->loadData($other_inflow_id);
        }
        else {
            $this->addrowDefault();
        }
    }

    public function loadData($other_inflow_id)
    {
        $period = OtherInflowPeriod::with([
                'otherInflows',
                'otherInflows.items'
            ])
            ->findOrFail($other_inflow_id);
        $other_inflow = $period->otherInflows->first();
        if ($other_inflow) {
            $this->itemArray = $other_inflow->items->map(function ($item) {
                return [
                    'inflow_item' => $item->inflow_item,
                    'expected_amt' => $item->expected_amt
                ];
            })->toArray();
        }
        

        $this->calculateTotals();
    }

    public function addrowDefault()
    {
        $this->itemArray[] = [
            'inflow_item' => '',
            'expected_amt' => null
        ];
    }

    public function updatedItemArray()
    {
        $this->calculateTotals();
    }

    public function removeItem($index)
    {
        unset($this->itemArray[$index]);
        $this->itemArray = array_values($this->itemArray);
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $total = 0;
        foreach ($this->itemArray as $key => $item) {
            // Remove commas from 'unit_cost' string and convert it to float
            $expected_amt = floatval(str_replace(',', '', $item['expected_amt']));
            $total += $expected_amt;
        }
        $this->total = $total;
    }

    public function render()
    {
        return view('livewire.inflows.other-inflows.inflow-breakdown');
    }
}
