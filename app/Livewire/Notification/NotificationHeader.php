<?php

namespace App\Livewire\Notification;

use Livewire\Component;

class NotificationHeader extends Component
{
    protected $listeners = [
        'switch-tab' => 'switchTab',
    ];

    public $unread_notifications;

    public $notifications;

    public $activeTab = 'all';

    public function markAllAsRead($id = null)
    {
        $this->dispatch('all-read');
        $this->dispatch('mark-all-as-read');
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        if ($this->activeTab == 'unread') {
            $this->dispatch('tab-unread');
        } else {
            $this->dispatch('tab-all');
        }
        // $this->dispatch('switchTab',$this->activeTab);
    }

    public function render()
    {
        return view('livewire.notification.notification-header', [
            'activeTab' => $this->activeTab,
            'unread_notifications' => $this->unread_notifications,
        ]);
    }
}
