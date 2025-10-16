<?php

namespace App\Livewire\Inflows\AcknowledgementReceipt;

use Livewire\Component;

class DocumentPreview extends Component
{

    public $organization;
    public $received_from;
    public $amount;
    public $reference;
    public $received_date;
    public $receiver;
    public $purpose;
    public $terms;
    public $bank;
    public $branch;
    public $receiver_position;
    public $project;
    public $type;

    protected $listeners = ['updatePreview' => 'loadPreview'];

    public function loadPreview($data)
    {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
    }

    public function render()
    {
        return view('livewire.inflows.acknowledgement-receipt.document-preview');
    }
}
