<div id="topnav-notifs" class="nav-item dropdown">
    <a href="#" class="nav-link px-0" data-bs-toggle="dropdown">
        <i class="ti ti-bell icon"></i>
        <span id="notif-count" class="badge badge-pill bg-red">
            {{ $unread_notifications }}
        </span>
    </a>

    <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card" id="notif-dropdown">
        <div id="notif-items">
            @foreach(auth()->user()->notifications()->latest()->take(10)->get() as $notification)
                <div class="list-group-item {{ !$notification->read_at ? 'unread' : '' }}">
                    <div>{{ $notification->data['title'] }}</div>
                    <div>{{ $notification->data['message'] }}</div>
                    @if (!$notification->read_at)
                        <a href="#" onclick="Livewire.emit('markAsRead', '{{ $notification->id }}')">Mark as read</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
