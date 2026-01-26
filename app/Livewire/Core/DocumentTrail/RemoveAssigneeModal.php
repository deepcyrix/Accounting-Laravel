<?php

namespace App\Livewire\Core\DocumentTrail;

use Livewire\Component;

class RemoveAssigneeModal extends Component
{

    public $modalId;
    public $type;
    public $entity;

    public function mount(
        $modalId = "removeAssigneeModal",
        $type = 'approver',
        $entity = "User"
    )
    {
        $this->modalId = $modalId;
        $this->type = $type;
        $this->entity = $entity;
    }


    public function render()
    {
        return view('livewire.core.document-trail.remove-assignee-modal');
    }
}
