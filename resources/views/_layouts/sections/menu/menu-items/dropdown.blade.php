<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false" >
    <span class="nav-link-icon d-md-none d-lg-inline-block">
      <i class="ti ti-{{ $menu->icon }}"></i>
    </span>
    <span class="nav-link-title">{{ $menu->name }}</span>
  </a>
  @if(isset($menu->submenu))
    @include('_layouts.sections.menu.menu-items.vertical-submenu',['menu' => $menu->submenu])
  @endif
</li>
