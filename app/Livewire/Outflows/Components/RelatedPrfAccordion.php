<?php

namespace App\Livewire\Outflows\Components;

use Livewire\Component;

class RelatedPrfAccordion extends Component
{

    public $entity;
    public $viewType;

    public $includeInPrint = true;

    public function mount($entity, $viewType = null)
    {
        $this->entity = $entity;
        $this->viewType = $viewType;
    }

    public function togglePrint()
    {
        if ($this->includeInPrint) {
            $this->includeInPrint = false;
        } else {
            $this->includeInPrint = true;
        }
    }

    public function render()
    {
        return view('livewire.outflows.components.related-prf-accordion');
    }
}
