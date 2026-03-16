<div>
  <div class="card-header">
    <h3 class="card-title">Notification</h3>
    <div class="ms-auto lh-1">
      <a href="#" id="mark-all-read" class="fs-5"
         wire:click.prevent="markAllAsRead">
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
          wire:click="setActiveTab('unread')">
            Unread
        </a>
      </li>
    </ul>
  </div>
</div>


@push('page-scripts')
<script>

document.addEventListener('livewire:init', () => {

    Livewire.on('all-read', () => {

        const badge = document.getElementById('notif-count');
        const markAll = document.getElementById('mark-all-read');

        if(badge) badge.style.display = 'none';
        if(markAll) markAll.style.display = 'none';

    });

});

</script>
@endpush
