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
    public $amount = 10; // Initial amount of notifications to load
    public $hasMore = true; // Flag to check if there are more notifications to load
    public $type = 'all';

    public function mount()
    {
        $this->loadNotifications();
    }

    public function load()
    {
        $this->amount += 10; // Increment the amount by 10
        if($this->type == 'all'){
            $this->loadNotifications();
        }
        else{
            $this->loadUnreadNotifications();
        }
        
    }

    public function loadNotifications()
    {
        // Fetch notifications for the active organization
        $newNotifications = auser()->notifications
            ->filter(function ($notification){
                return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
            });

        // If there are no new notifications, set hasMore to false
        if ($newNotifications->count() < 10) {
            $this->hasMore = false;
        }

        // Assign the notifications to the property
        $this->notifications = $newNotifications;
    }

    public function loadUnreadNotifications()
    {
        // Fetch unread notifications for the active organization
        $newNotifications = auser()->unreadNotifications
            ->filter(function ($notification){
                return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
            });

        // If there are no new notifications, set hasMore to false
        if ($newNotifications->count() < 10) {
            $this->hasMore = false;
        }

        // Assign the notifications to the property
        $this->notifications = $newNotifications;
    }

    public function tabAll()
    {
        $this->type = 'all';
        $this->amount = 10; // Reset the amount to 10 for tab change
        $this->loadNotifications();
    }

    public function tabUnread()
    {
        $this->type = 'unread';
        $this->amount = 10; // Reset the amount to 10 for tab change
        $this->loadUnreadNotifications();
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
