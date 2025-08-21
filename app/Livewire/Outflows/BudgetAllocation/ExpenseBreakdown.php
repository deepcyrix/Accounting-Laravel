<?php

namespace App\Livewire\Outflows\BudgetAllocation;

use App\Models\Outflows\BudgetAllocationPeriod;
use Livewire\Component;

class ExpenseBreakdown extends Component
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
            $unitCost = floatval(str_replace(',', '', $item['budget_amt']));
            $attributes['itemArray'][$key]['budget_amt'] = $unitCost;
        } 
        return $attributes;

    }

    public function rules()
    {
        return [
            'itemArray.*.budget_item' => 'required|string|max:255',
            'itemArray.*.budget_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99|min:0',
        ];
    }

    public function mount($budget_allocation_id = null)
    {
        if ($so_lines = old('so_lines')) {
            $this->itemArray = json_decode($so_lines, true);
            $this->calculateTotals();
        }
        else if ($budget_allocation_id) {
            $this->loadData($budget_allocation_id);
        }
        else {
            $this->addrowDefault();
        }
    }

    public function addrowDefault()
    {
        $this->itemArray[] = [
            'budget_item' => '',
            'budget_amt' => null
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
            $budget_amt = floatval(str_replace(',', '', $item['budget_amt']));
            $total += $budget_amt;
        }
        $this->total = $total;
    }

    public function loadData($budget_allocation_id)
    {
        $period = BudgetAllocationPeriod::with([
                'budgetAllocations',
                'budgetAllocations.allocationItems'
            ])
            ->findOrFail($budget_allocation_id);
        $budget_allocation = $period->budgetAllocations->first();
        if ($budget_allocation) {
            $this->itemArray = $budget_allocation->allocationItems->map(function ($item) {
                return [
                    'budget_item' => $item->allocation_item,
                    'budget_amt' => $item->approx_amt
                ];
            })->toArray();
        }

        $this->calculateTotals();
    }

    public function render()
    {
        return view('livewire.outflows.budget-allocation.expense-breakdown');
    }
}
