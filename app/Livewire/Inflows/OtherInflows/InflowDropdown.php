<?php

namespace App\Livewire\Inflows\OtherInflows;

use App\Models\Inflows\OtherInflow;
use Livewire\Attributes\On; 
use Livewire\Component;

class InflowDropdown extends Component
{

    public $item_id;
    public $startDate = null; // Default value
    public $endDate = null;   // Default value
    public $otherInflows = [];
    public $loaded = false;

    public $deleteId = null;

    public $restoreId = null;

    public $isArchive = false;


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

        $otherinflows = OtherInflow::organizationWide()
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
            ->where('other_inflow_period_id', $this->item_id)
            ->sortable()
            ->orderBy('expected_date')
            ->get()
            ;
        
        $this->otherInflows = $otherinflows ?? [];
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
        if ($this->deleteId) {
            $record = OtherInflow::where('id',$this->deleteId)->first();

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
    }

    public function restoreRecord()
    {
        if ($this->restoreId) {
            $record = OtherInflow::withTrashed()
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
        return view('livewire.inflows.other-inflows.inflow-dropdown',[
            'otherInflows' => $this->otherInflows
        ]);
    }
}
