<div class="dropdown-menu">
  <div class="dropdown-menu-columns">
    <div class="dropdown-menu-column">
      @foreach ($menu as $submenu)
        @if($submenu->dropend == "true")
          <div class="dropend">
            <a class="dropdown-item dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false" >
              <span class="nav-link-icon d-md-none d-lg-inline-block">
                <i class="ti ti-{{ $submenu->icon }}"></i>
              </span>
              <span class="nav-link-title">{{ $submenu->name }}</span>
            </a>
            @if(isset($submenu->dropitems))
              @include('_layouts.sections.menu.menu-items.submenu-dropitem',['menu' => $submenu->dropitems])
            @endif
          </div>
        @else
          <a class="dropdown-item" href="@if(isset($submenu->url)){{asset($submenu->url)}} @endif">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <i class="ti ti-{{ $submenu->icon }}"></i>
            </span>
            <span class="nav-link-title">{{ $submenu->name }}</span>
          </a>
        @endif
      @endforeach
    </div>
  </div>
</div>
