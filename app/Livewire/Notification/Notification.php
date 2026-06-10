<?php

namespace App\Livewire\Notification;

use Livewire\Component;

class Notification extends Component
{
    public $notifications;
    public $type = 'all';
    public $page = 1;
    public $perPage = 25;
    public $hasMore = true;

    protected $listeners = [
        'tab-unread' => 'tabUnread',
        'tab-all' => 'tabAll',
    ];

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        if ($this->type == 'all') {
            $this->notifications = auser()->notificationsOver()
                ->organizationWide()
                ->latest()
                ->take($this->perPage)
                ->get();
        } else { // unread tab
            $this->notifications = auser()->notificationsOver()
                ->organizationWide()
                ->whereNull('read_at')
                ->latest()
                ->take($this->perPage)
                ->get();
        }

        // Check if there are more notifications for "See More"
        $this->hasMore = $this->notifications->count() >= $this->perPage;
    }

    public function markAsRead($id = null)
    {
        $notification = auser()->notificationsOver()
            ->organizationWide()
            ->when($id, function ($query) use ($id) {
                return $query->where('id', $id);
            })->get();

        $notification->markAsRead();

        // Refresh the notifications list so UI updates immediately
        $this->loadNotifications();

        // Update the badge count
        $this->dispatch('counter-minus');

        // Refresh the NotificationHeader badge instantly
        $this->emitTo('notification.notification-header', 'reloadNotifications');
    }

    public function markAsUnread($id)
    {
        $notification = auser()->notificationsOver()
            ->organizationWide()
            ->when($id, function ($query) use ($id) {
                return $query->where('id', $id);
            })->get();

        $notification->markAsUnread();

        // Refresh the notifications list so UI updates immediately
        $this->loadNotifications();

        // Update the badge count
        $this->dispatch('counter-plus');

        // Refresh the NotificationHeader badge instantly
        $this->emitTo('notification.notification-header', 'reloadNotifications');
    }

    public function markAllAsRead()
    {
        $this->markAsRead();
    }

    public function tabAll()
    {
        $this->type = 'all';
        $this->loadNotifications();
    }

    public function tabUnread()
    {
        $this->type = 'unread';
        $this->loadNotifications();
    }

    public function render()
    {
        return view('livewire.notification.notification', [
            'notifications' => $this->notifications,
        ]);
    }
}
