<header class="navbar navbar-expand-md navbar-light d-print-none">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
      <a href="/">
        <img src="{{ asset('doi/assets/branding/fw-logo.png') }}" width="110" height="32" alt="Overflow" class="navbar-brand-image">
      </a>
    </h1>
    <div class="navbar-nav flex-row order-md-last">
      <a class="nav-link nav-link-expand px-0" title="Maximize">
        <i class="ti ti-maximize icon"></i>
      </a>
      <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
        <i class="ti ti-moon icon"></i>
      </a>
      <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
        <i class="ti ti-sun icon"></i>
      </a>
      <div class="nav-item dropdown d-md-flex me-3">
        @include('_layouts.sections.menu.menu-items.user-notifications', ['notifications' => auser()->unreadNotifications])
      </div>
      <div class="nav-item dropdown">
        @include('_layouts.sections.menu.menu-items.user-dropdown')
      </div>
    </div>
    <div class="collapse navbar-collapse" id="navbar-menu">
      <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
        <ul class="navbar-nav">
          <li class="nav-item {{ activeMenu('portal.home') }}">
            <a class="nav-link" href="{{ route('portal.home') }}">
              <span class="nav-link-title">
                <i class="ti ti-home"></i> Home
              </span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</header>