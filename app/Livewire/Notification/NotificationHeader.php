<?php

namespace App\Livewire\Notification;

use Livewire\Component;

class NotificationHeader extends Component
{
    public $unread_notifications;
    public $activeTab = 'all';

    protected $listeners = [
        'reloadNotifications' => 'loadNotifications',
        'markAllAsRead' => 'markAllAsRead',
    ];

    public function mount()
    {
        $this->loadUnreadCount();
    }

    public function loadUnreadCount()
    {
        $this->unread_notifications = auth()->user()
            ->unreadNotifications()
            ->count();
    }

    public function markAsRead($id = null)
    {
        $notification = auser()->notificationsOver()
            ->organizationWide()
            ->when($id, function ($query) use ($id) {
                return $query->where('id', $id);
            })->get();

        $notification->markAsRead();

        $this->loadNotifications();

        $this->dispatch('counter-minus');

        $this->emitTo('notification.notification-header', 'reloadNotifications');
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);
        $this->loadUnreadCount();
        $this->dispatch('all-read');
        $this->dispatch('reload-dropdown');
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;

        if ($tab === 'all') {
            $this->dispatch('tab-all');
        }

        if ($tab === 'unread') {
            $this->dispatch('tab-unread');
        }
    }

    public function render()
    {
        return view('livewire.notification.notification-header', [
            'activeTab' => $this->activeTab,
            'unread_notifications' => $this->unread_notifications,
        ]);
    }
}

