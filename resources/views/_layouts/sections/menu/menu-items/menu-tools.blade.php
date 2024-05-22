<div class="navbar-nav flex-row order-md-last">
  <div class="d-none d-md-flex">
    <div class="nav-item d-none d-md-flex">
      {{-- <a class="nav-link nav-link-expand px-0" title="Lock Screen">
        <i class="ti ti-lock icon"></i>
      </a> --}}
    </div>
    <div class="nav-item d-none d-md-flex">
      <a class="nav-link nav-link-expand px-0" title="Maximize">
        <i class="ti ti-maximize icon" style="cursor:pointer"></i>
      </a>
    </div>
    <div class="nav-item d-md-flex">
      <a href="#" id="search-open" class="nav-link px-0">
        <i class="ti ti-search icon"></i>
      </a>
    </div>
    {{-- <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
      <i class="ti ti-moon icon"></i>
    </a>
    <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
      <i class="ti ti-sun icon"></i>
    </a>   --}}
    <div class="nav-item dropdown d-md-flex">
      @include('_layouts.sections.menu.menu-items.user-notifications',
      [
        'notifications' => auser()->notifications->filter(function ($notification){
          return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        }),
        'unread_notifications' => auser()->unreadNotifications->filter(function ($notification){
          return isset($notification->data['organization']) && $notification->data['organization'] == auth()->user()->active_organization_id;
        })
      ])
    </div>
  </div>

  <div class="nav-item dropdown">
    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
      @if(auser()->avatar)
        <img class="avatar avatar-sm rounded-circle"
        src="{{ getSftpStaticFile(auser()->avatar) }}"
        height="40" width="40"/>
      @else
        <span class="avatar avatar-sm rounded-circle"
        id="attachment-span-tag" style="height:40px;width:40px;">{{ auser()->initialName() }}</span>
      @endif
      <div class="d-none d-xl-block ps-2">
        <div>{{ auser()->full_name }}</div>
        <div class="mt-1 small text-muted">{{ auser()->bio }}</div>
      </div>
    </a>
    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
      <a href="{{ route('account.profile') }}" class="dropdown-item {{ activeMenu('account.profile') }}"><i class="ti ti-settings me-1"></i>Profile & account</a>
        @auth
          <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="ti ti-door-exit me-1"></i>Logout
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
          </form>
        @endauth
    </div>
  </div>
</div>
