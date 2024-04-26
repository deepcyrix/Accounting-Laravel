<?php

namespace App\Http\Livewire;

use Livewire\Component;

class NotificationHeader extends Component
{
    protected $listeners = [
        'switchTab'=> 'switchTab',
    ];
    public $unread_notifications;
    public $notifications;
    public $activeTab = 'all';

    public function markAllAsRead($id = null)
    {
        $this->emit('allRead');
        $this->emit('markAllAsRead');
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        if($this->activeTab == 'unread')
        {
            $this->emit('tabUnread');
        }
        else{
            $this->emit('tabAll');
        }
        // $this->emit('switchTab',$this->activeTab);
    }

    public function render()
    {
        return view('livewire.notification-header',['activeTab' => $this->activeTab]);
    }
}
