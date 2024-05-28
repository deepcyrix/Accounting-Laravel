<?php

namespace App\Livewire\Notification;

use Livewire\Component;

class Notification extends Component
{
    protected $listeners = [
        'mark-all-as-read'=> 'markAllAsRead',
        'tab-unread'=> 'tabUnread',
        'tab-all'=> 'tabAll',
    ];

    // public $notifications;
    public $amount = 10; // Initial amount of notifications to load
    public $page = 1;
    public $perPage = 10;
    public $hasMore = true; // Flag to check if there are more notifications to load
    public $type = 'all';


    public function tabAll()
    {
        $this->type = 'all';
        $this->page = 1;
        $this->perPage = 10; // Reset the amount to 10 for tab change
    }

    public function tabUnread()
    {
        $this->type = 'unread';
        $this->page = 1;
        $this->perPage = 10; // Reset the amount to 10 for tab change
    }

    public function markAsRead($id = null)
    {
        $notification = auser()->notifications
        ->when($id, function ($query) use ($id) {
            return $query->where('id', $id);
        });
        $notification->markAsRead();
        $this->dispatch('counter-minus');
    }

    public function markAsUnread($id)
    {
        $notification = auser()->notifications
        ->when($id, function ($query) use ($id) {
            return $query->where('id', $id);
        });
        $notification->markAsUnread();
        $this->dispatch('counter-plus');
    }

    public function markAllAsRead()
    {
        if(auser()->unreadNotifications->count() > 0){
            $this->markAsRead();
        }
    }

    public function render()
    {
        if ($this->type == 'all') {
            $this->hasMore = true;
            $notifications = auser()->notifications
                ->filter(function ($notification) {
                    return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
                })
                // ->take($this->amount)
                ->forPage($this->page, $this->perPage);

            if ($notifications->count() < 10) {
                $this->hasMore = false;
            }
            if($this->hasMore){
                $this->dispatch('tabChanged', $this->type, $this->hasMore);
            }
        }
        else{
            $this->hasMore = true;
            $notifications = auser()->unreadNotifications
                ->filter(function ($notification) {
                    return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
                })
                ->forPage($this->page, $this->perPage);
            
            if ($notifications->count() < 10) {
                $this->hasMore = false;
            }
            if($this->hasMore){
                $this->dispatch('tabChanged', $this->type, $this->hasMore);
            }
        }
        
        return view('livewire.notification.notification',[
            'notifications' => $notifications
        ]);
    }
}