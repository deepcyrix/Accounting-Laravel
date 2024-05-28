<?php

namespace App\Livewire\Notification;

use App\Models\Activity;
use App\Models\User;
use Livewire\Component;

class LoadButton extends Component
{
    public $page;
    public $perPage;
    public $loadSome;
    public $hasMore = true;
    public $type;

    protected $listeners = [
        'mark-all-as-read'=> 'markAllAsRead',
        'tabChanged' => 'tabChanged',
    ];

    public function mount($page = 1, $perPage = 1, $type = 'all')
    {
        $this->page = $page + 1; //increment the page
        $this->perPage = $perPage;
        $this->loadSome = false; //show the button
        $this->type = $type;
    }

    public function tabChanged($type, $hasMore)
    {
        $this->loadSome = false;
        $this->hasMore = $hasMore;
        $this->type = $type;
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

    public function loadMore()
    {
        $this->loadSome = true;
    }

    public function render()
    {
        if ($this->loadSome) {
            if ($this->type == 'all') {
                $notifications = auser()->notifications
                    ->filter(function ($notification) {
                        return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
                    })
                    // ->take($this->amount)
                    ->forPage($this->page, $this->perPage);
    
                if ($notifications->count() < 10) {
                    $this->hasMore = false;
                }
            }
            else{
                $notifications = auser()->unreadNotifications
                    ->filter(function ($notification) {
                        return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
                    })
                    ->forPage($this->page, $this->perPage);
    
                if ($notifications->count() < 10) {
                    $this->hasMore = false;
                }
            }
            
            return view('livewire.notification.notification', [
                'notifications' => $notifications,
            ]);
        } else {
            return view('livewire.notification.load-button');
        }
    }
}
