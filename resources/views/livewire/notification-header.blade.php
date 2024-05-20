<div>
  <div class="card-header">
    <h3 class="card-title">Notification</h3>
    <div class="ms-auto lh-1">
      <a href="#" class="fs-5"
      wire:click.prevent="markAllAsRead">
        {{ $unread_notifications->empty() ?  'Mark all as read' : ''}}
      </a>
    </div>
  </div>
  <div class="card-body">
    <ul class="nav nav-pills" data-bs-toggle="tabs">
      <li class="nav-item">
        <a class="nav-link {{ $activeTab == 'all' ? 'active' : '' }}"
          data-bs-toggle="tab"
          href="#all-notif"
          role="tab"
          aria-controls="all-notif"
          aria-selected="{{ $activeTab == 'all' ? 'true' : 'false' }}"
          wire:click="setActiveTab('all')">
            All
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ $activeTab == 'unread' ? 'active' : '' }}"
          data-bs-toggle="tab"
          href="#unread-notif"
          role="tab"
          aria-controls="unread-notif"
          aria-selected="{{ $activeTab == 'unread' ? 'true' : 'false' }}"
          wire:click="setActiveTab('unread')">
            Unread
        </a>
      </li>
    </ul>
  </div>
  </div>
  @push('scripts')
  <script>
    document.addEventListener('livewire:init', function () {
      Livewire.on('all-read', function() {
        $('#notif-count').html(0);
        $('#notif-count').hide();
        $('#mark-all-read').closest('.notif-content').hide();
      });
    });
  </script>
  @endpush
