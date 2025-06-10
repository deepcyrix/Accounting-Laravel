<?php

namespace App\Livewire\Outflows\BudgetAllocation;

use App\Models\Outflows\BudgetAllocation;
use Livewire\Attributes\On; 
use Livewire\Component;

class AllocationDropdown extends Component
{

    public $item_id;
    public $startDate = null; // Default value
    public $endDate = null;   // Default value
    public $budgetAllocations = [];
    public $loaded = false;


    public function mount($item_id, $startDate = null, $endDate = null)
    {
        $this->item_id = $item_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    #[On('loadBreakdown.{item_id}')]
    public function loadBreakdown($item_id, $startDate, $endDate)
    {
        $this->item_id = $item_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->fetchData();
    }

    public function fetchData()
    {
        $budgetAllocations = BudgetAllocation::organizationWide()
            ->withTrashed()
            ->with([
                'project',
                'creator',
            ])
            ->where('budget_allocation_period_id', $this->item_id)
            ->sortable()
            ->orderBy('approx_date')
            ->get()
            ;
        $this->budgetAllocations = $budgetAllocations ?? [];
    }

    public function render()
    {
        return view('livewire.outflows.budget-allocation.allocation-dropdown',[
            'budgetAllocations' => $this->budgetAllocations
        ]);
    }
}
