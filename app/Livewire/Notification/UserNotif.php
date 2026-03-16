<?php

namespace App\Livewire\Notification;

use Livewire\Component;

class UserNotif extends Component
{
    public $unread_notifications;
    public $notifications;
    public $activeTab = 'all';

    protected $listeners = [
        'reload-dropdown' => 'loadNotifications'
    ];


    public function mount()
    {
        $this->loadNotifications();
    }

    // public function loadNotifications()
    // {
    //     $this->notifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->get();
    //     $this->unread_notifications = auth()->user()->unreadNotifications()->count();
    // }

    public function loadNotifications()
    {
        $this->unread_notifications = auth()->user()
            ->notificationsOver()
            ->organizationWide()
            ->whereNull('read_at')
            ->count();
    }

    // This is triggered when bell is clicked
    public function markAllAsRead()
    {
        // Mark all organization-wide unread notifications as read
        $notifications = auth()->user()
            ->notificationsOver()
            ->organizationWide()
            ->whereNull('read_at')
            ->get();

        foreach ($notifications as $notification) {
            $notification->markAsRead();
        }

        $this->loadNotifications(); // refresh counts
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.notification.user-notif');
    }
}
