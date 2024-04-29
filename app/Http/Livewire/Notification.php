<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Notification extends Component
{

    protected $listeners = [
        'markAllAsRead'=> 'markAllAsRead',
    ];
    public $notifications;
    public $unread = true;

    public function mount($notifications)
    {
        $this->notifications = $notifications;
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()
        ->unreadNotifications
        ->when($id, function ($query) use ($id) {
            return $query->where('id', $id);
        });
        $notification->markAsRead();
        $this->loadNotifications();
        $this->unread = false;
        $this->emit('counterMinus');
    }

    public function markAsUnread($id)
    {
        $notifs = auth()->user()
        ->notifications
        ->when($id, function ($query) use ($id) {
            return $query->where('id', $id);
        })
        ->markAsUnread();
        $this->loadNotifications();
        $this->unread = true;
        $this->emit('counterPlus');
    }

    public function loadNotifications()
    {
        // Fetch the user's unread notifications from the database
        $this->notifications = auth()->user()->unreadNotifications->filter(function ($notification){
            return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        });
    }

    public function markAllAsRead()
    {
        dd("trigger");
    }

    public function render()
    {
        return view('livewire.notification');
    }
}
