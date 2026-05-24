<?php

namespace App\Livewire\Outflows\CashAdvance;

use Livewire\Component;

class CalfValidation extends Component
{

    public $advanceEntry;
    public $type;
    public $viewType;
    public $isEditMode = false;

    public $cash_reimbursed;
    public $reimbursed_by;
    public $reimbursed_date;
    public $attachment;

    public $cash_returned;
    public $received_by;
    public $returned_date;

    public function mount($advanceEntry, $type, $viewType = null)
    {
        $this->advanceEntry = $advanceEntry;
        $this->type = $type;
        $this->viewType = $viewType;

        if ($advanceEntry->reimbursement) {
            $this->cash_reimbursed = $advanceEntry->reimbursement->cash_reimbursed;
            $this->reimbursed_by = $advanceEntry->reimbursement->reimbursed_by;
            $this->reimbursed_date = $advanceEntry->reimbursement->reimbursed_date;

        } else if ($advanceEntry->cashReturn) {
            $this->cash_returned = $advanceEntry->cashReturn->cash_returned;
            $this->received_by = $advanceEntry->cashReturn->received_by;
            $this->returned_date = $advanceEntry->cashReturn->returned_date;
        }
    }

    public function toggleEdit()
    {
        $this->isEditMode = !$this->isEditMode;
    }
    public function render()
    {
        return view('livewire.outflows.cash-advance.calf-validation');
    }
}
