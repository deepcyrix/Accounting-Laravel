<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Notification extends Component
{

    protected $listeners = [
        'markAllAsRead'=> 'markAllAsRead',
        'tabUnread'=> 'tabUnread',
        'tabAll'=> 'tabAll',
    ];
    public $notifications;
    public $unread_notifications;

    public function mount()
    {
        $this->notifications = auser()->notifications->filter(function ($notification){
            return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        });
    }

    public function tabAll()
    {
        $this->notifications = auser()->notifications->filter(function ($notification){
            return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        });
    }

    public function tabUnread()
    {
        $this->notifications = auser()->unreadNotifications->filter(function ($notification){
            return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        });
    }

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
        $this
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
