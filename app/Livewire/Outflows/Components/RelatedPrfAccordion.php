<?php

namespace App\Livewire\Outflows\Components;

use Livewire\Component;

class RelatedPrfAccordion extends Component
{

    public $entity;

    public $includeInPrint = false;

    public function mount($entity)
    {
        $this->entity = $entity;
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
