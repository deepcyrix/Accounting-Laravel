<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Notification extends Component
{

    protected $listeners = [
        'markAllAsRead'=> 'markAllAsRead',
    ];
    public $notifications;

    public function markAsRead($id = null)
    {
        $notification = $this
        ->notifications
        ->when($id, function ($query) use ($id) {
            return $query->where('id', $id);
        });
        $notification->markAsRead();
        $this->emit('counterMinus');
    }

    public function markAsUnread($id)
    {
        $notifs = $this
        ->notifications
        ->when($id, function ($query) use ($id) {
            return $query->where('id', $id);
        })
        ->markAsUnread();
        $this->emit('counterPlus');
    }

    public function markAllAsRead()
    {
        $this->markAsRead();
    }

    public function render()
    {
        return view('livewire.notification');
    }
}
