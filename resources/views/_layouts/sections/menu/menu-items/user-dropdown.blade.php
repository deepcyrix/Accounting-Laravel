<a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
  <img class="avatar avatar-sm rounded-circle" src="{{ route('account.users.retrieve', auser()->uuid) }}" height="40" width="40"/>
  <div class="d-none d-xl-block ps-2">
    <div>{{ auser()->full_name }}</div>
    <div class="mt-1 small text-muted">{{ auser()->bio }}</div>
  </div>
</a>
<div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
  @if(auser()->hasRole(['Manager']))
    @if(auser()->active_organization_id)
    <a href="{{ route('portal.company') }}" class="dropdown-item text-primary {{ activeMenu('portal.company') }}"><i class="ti ti-building-skyscraper me-1"></i><strong>{{ auser()->organization->name }}</strong></a>
    @endif
  <div class="dropdown-divider"></div>
  @endif
  <a href="{{ route('account.profile') }}" class="dropdown-item {{ activeMenu('account.profile') }}"><i class="ti ti-settings me-1"></i>My Account</a>
    @auth
      <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="ti ti-door-exit me-1"></i>Logout
      </a>
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
          @csrf
      </form>
    @endauth
</div>
