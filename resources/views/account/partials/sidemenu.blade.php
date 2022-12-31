<ul class="nav nav-tabs flex-column border-bottom-0" id="nav-tab" aria-orientation="vertical">
  <li class="nav-item">
    <a href="{{ route('account.profile') }}" class="nav-link tabs shadow-sm {{ activeMenu('account.profile') }}">
      <i class="ti ti-settings me-2"></i>
      <b>Basic Profile</b>
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('account.password-change') }}" class="nav-link tabs shadow-sm {{ activeMenu('account.password-change') }}">
      <i class="ti ti-key me-2"></i>
      <b>Change Password</b>
    </a>
  </li>
  <li class="nav-item">
    <a href="{{ route('account.2fa') }}" class="nav-link tabs shadow-sm {{ activeMenu('account.2fa') }}">
      <i class="ti ti-lock me-2"></i>
      <b>Two Factor Authentication</b>
    </a>
  </li>
  @role('Administrator')
  <li class="nav-item">
    <a href="{{ route('account.smtp') }}" class="nav-link tabs shadow-sm {{ activeMenu('account.smtp') }}">
      <i class="ti ti-palette me-2"></i>
      <b>SMTP Settings</b>
    </a>
  </li>
  @endrole
  <li class="nav-item">
    <a href="{{ route('account.devices.index') }}" class="nav-link tabs shadow-sm {{ activeMenu('account.devices.index') }}">
      <i class="ti ti-devices me-2"></i>
      <b>My Devices</b>
    </a>
  </li>
</ul>
