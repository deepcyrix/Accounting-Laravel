<?php

namespace App\Http\Livewire;

use Livewire\Component;

class NotificationHeader extends Component
{
    public $notifications;

    public function markAllAsRead($id = null)
    {
        $this->emit('allRead');
        $this->emit('markAllAsRead');
    }

    public function render()
    {
        return view('livewire.notification-header');
    }
}
