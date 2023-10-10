<li class="nav-item {{ activeMenu($menu->slug ?? '') }}">
  <a class="nav-link" href="@if(isset($menu->url)){{asset($menu->url)}} @endif">
    <span class="nav-link-icon d-md-none d-lg-inline-block">
      <i class="ti ti-{{ $menu->icon }}"></i>
    </span>
    <span class="nav-link-title">{{$menu->name}}</span>
  </a>
</li>
