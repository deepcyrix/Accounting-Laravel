<div id="topnav-notifs" class="nav-item dropdown d-none d-md-flex me-3" wire:ignore>
    <a href="#"
       class="nav-link px-0"
       data-bs-toggle="dropdown"
       data-bs-auto-close="outside"
       aria-label="Show notifications">

        <i class="ti ti-bell icon"></i>

        <span class="badge badge-pill bg-red mb-3 fs-6 {{ $unread_notifications == 0 ? 'd-none' : '' }}"
              id="notif-count">
          {{ $unread_notifications }}
        </span>
    </a>

    <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
        @include('_layouts.sections.menu.menu-items.notifications')
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const bellToggle = document.querySelector('#topnav-notifs [data-bs-toggle="dropdown"]');

    if (bellToggle) {
        bellToggle.addEventListener('shown.bs.dropdown', function () {

            let component = Livewire.find(
                document.querySelector('#topnav-notifs').closest('[wire\\:id]').getAttribute('wire:id')
            );

            component.call('markAllAsRead').then(() => {

                // instantly update badge UI
                let badge = document.getElementById('notif-count');

                if (badge) {
                    badge.innerText = '0';
                    badge.style.display = 'none';
                }

                let markAll = document.getElementById('mark-all-read');
                if (markAll) {
                    markAll.style.display = 'none';
                }

            });

        });
    }

});
</script>
