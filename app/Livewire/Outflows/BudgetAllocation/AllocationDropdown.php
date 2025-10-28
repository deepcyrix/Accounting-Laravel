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

    public $deleteId = null;
    public $showDeleteModal = false;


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
            // ->withTrashed()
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

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    #[On('deleteRecord')]
    public function deleteRecord()
    {
        if ($this->deleteId) {
            $record = BudgetAllocation::where('id',$this->deleteId)->first();

            if ($record) {
                $record->delete();
            }

            // Refresh data
            $this->fetchData();

            // Reset state
            $this->showDeleteModal = false;
            $this->deleteId = null;

            // Optional success flash or browser event
            session()->flash('info', 'Record deleted successfully!');
            // $this->dispatch('notify', type: 'success', message: 'Record deleted successfully.');
        }
    }

    public function render()
    {
        return view('livewire.outflows.budget-allocation.allocation-dropdown',[
            'budgetAllocations' => $this->budgetAllocations
        ]);
    }
}
