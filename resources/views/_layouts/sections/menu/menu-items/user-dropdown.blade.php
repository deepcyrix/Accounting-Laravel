<a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
  @if(auser()->avatar)
    <img class="avatar avatar-sm rounded-circle" 
    src="/{{ auser()->avatar }}"
    {{-- src="{{ route('account.users.retrieve', auser()->uuid) }}"  --}}
    height="40" width="40"/>
  @else
    <span class="avatar avatar-sm rounded-circle"
    id="attachment-span-tag" style="height:40px;width:40px;">{{ auser()->initialName() }}</span>
  @endif
  {{-- <img class="avatar avatar-sm rounded-circle" src="{{ getUserAvatar() }}" height="40" width="40"/> --}}
  {{-- <div class="d-none d-xl-block ps-2">
    <div>{{ auser()->full_name }}</div>
    <div class="mt-1 small text-muted">{{ auser()->bio }}</div>
  </div> --}}
</a>
<div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
    <div class="dropdown-item d-flex">
      <span class="avatar avatar-sm rounded-circle me-2"
        id="attachment-span-tag" style="height:40px;width:40px;">{{ auser()->initialName() }}
      </span>
      <div class="d-flex flex-column">
        {{ auser()->full_name }}
        <span class="text-muted">Admin</span>
      </div>
    </div>
    <a href="{{ route('account.profile') }}" class="dropdown-item {{ activeMenu('account.profile') }} ps-3"><i class="ti ti-settings me-1"></i>My Account</a>
    @auth
      <a class="dropdown-item ps-3" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="ti ti-door-exit me-1"></i>Logout
      </a>
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
          @csrf
      </form>
    @endauth
</div>
