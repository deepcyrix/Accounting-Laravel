<div class="dropdown-menu">
  @foreach ($menu as $submenu)
    <a href="{{ $submenu->url }}" class="dropdown-item">
      <span class="nav-link-icon d-md-none d-lg-inline-block">
        <i class="ti ti-{{ $submenu->icon }}"></i>
      </span>
      <span class="nav-link-title">{{ $submenu->name }}</span>
    </a>
  @endforeach
</div>
