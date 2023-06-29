<div id="topnav-notifs" class="nav-item dropdown d-none d-md-flex me-3">
  <a href="" class="nav-link px-0"  data-bs-toggle="dropdown" tabindex="-1" aria-label="Show notifications">
    <i class="ti ti-bell icon"></i>
    @if($notifications->where('data.project','solarflow')->count() > 0)
      <span class="badge badge-pill bg-red mb-3 fs-6" id="notif-count">{{$notifications->where('data.project')->count()}}</span></h3>
    @else
      <span class="bell" id="bell"></span>
      </h3>
    @endif
    </span>
  </a>
  <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
    @include('_layouts.sections.menu.menu-items.notifications')
  </div>
</div>