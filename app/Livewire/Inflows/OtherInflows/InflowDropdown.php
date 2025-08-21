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

    public $with_trashed;


    public function mount($item_id, $startDate = null, $endDate = null, $with_trashed = false)
    {
        $this->item_id = $item_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->with_trashed = $with_trashed;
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
        if ($this->with_trashed) {
            $otherinflows = OtherInflow::organizationWide()
                ->withTrashed()
                ->with([
                    'project',
                    'creator',
                ])
                ->where('other_inflow_period_id', $this->item_id)
                ->sortable()
                ->orderBy('expected_date')
                ->get()
                // ->paginate(50)
                // ->withQueryString()
                ;
        }
        else {
            $otherinflows = OtherInflow::organizationWide()
                ->with([
                    'project',
                    'creator',
                ])
                ->where('other_inflow_period_id', $this->item_id)
                ->sortable()
                ->orderBy('expected_date')
                ->get()
                // ->paginate(50)
                // ->withQueryString()
                ;
        }
        
        $this->otherInflows = $otherinflows ?? [];
    }


    public function render()
    {
        return view('livewire.inflows.other-inflows.inflow-dropdown',[
            'otherInflows' => $this->otherInflows
        ]);
    }
}
