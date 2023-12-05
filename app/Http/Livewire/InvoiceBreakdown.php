<?php

namespace App\Http\Livewire;

use Livewire\Component;
// use Livewire\Attributes\On;

class InvoiceBreakdown extends Component
{
    protected $listeners = ['item-update' => 'updatePostList'];

    // #[On('item-update')]
    public function updatePostList()
    {
        dd('Update');
    }
    public function render()
    {
        return view('livewire.invoice-breakdown');
    }
}
