<?php

namespace App\Livewire\Outflows\BudgetAllocation;

use App\Models\Outflows\BudgetAllocation;
use Illuminate\Validation\ValidationException;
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

    public $restoreId = null;

    public $isArchive = false;

    public $parentChecked = false;

    #[On('parentCheckboxToggled')]
    public function onParentCheckboxToggled($item_id, $checked)
    {
        if ($item_id == $this->item_id) {
            $this->parentChecked = $checked;
        }
    }

    public function mount($item_id, $startDate = null, $endDate = null, $isArchive = false)
    {
        $this->item_id = $item_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->isArchive = $isArchive;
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
        $isArchive = $this->isArchive;
        $budgetAllocations = BudgetAllocation::organizationWide()
            // ->withTrashed()
            ->when($isArchive, function($query) use($isArchive){
                if ($isArchive) {
                    $query->onlyTrashed();
                }
            })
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

    #[On('deleteRecord.{item_id}')]
    public function triggerDeleteRecord($value)
    {
        $this->deleteId = $value;
        $this->deleteRecord();
    }

    #[On('restoreRecord.{item_id}')]
    public function triggerRestoreRecord($value)
    {
        $this->restoreId = $value;
        $this->restoreRecord();
    }

    public function deleteRecord()
    {
        try {
            if ($this->deleteId) {
                $record = BudgetAllocation::where('id',$this->deleteId)->first();

                if ($record) {
                    $record->delete();
                }

                // Refresh data
                $this->fetchData();

                // Reset state
                $this->deleteId = null;

                // Optional success flash or browser event
                $this->dispatch('notify', type: 'success', message: 'Record deleted successfully.');
            }
        } catch (ValidationException $e) {

            $message = collect($e->errors())
                ->flatten()
                ->first();

            $this->dispatch(
                'notify',
                type: 'error',
                message: $message
            );

        } catch (\Exception $e) {

            $this->dispatch(
                'notify',
                type: 'error',
                message: 'Unable to delete record.'
            );

            report($e);
        }
    }

    public function restoreRecord()
    {
        if ($this->restoreId) {
            $record = BudgetAllocation::withTrashed()
                ->where('id',$this->restoreId)
                ->first();

            if ($record) {
                $record->restore();
            }

            // Refresh data
            $this->fetchData();

            // Reset state
            $this->restoreId = null;

            // Optional success flash or browser event
            $this->dispatch('notify', type: 'success', message: 'Record restored successfully.');
        }
    }

    public function render()
    {
        return view('livewire.outflows.budget-allocation.allocation-dropdown',[
            'budgetAllocations' => $this->budgetAllocations
        ]);
    }
}
