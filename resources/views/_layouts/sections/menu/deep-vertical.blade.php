<aside class="navbar navbar-vertical navbar-expand-lg navbar-transparent">
  <div class="container-fluid">

    {{-- Sidebar header starts --}}
    <div id="sidebar-header" class="d-flex align-items-center">
      <a href="/" class="navbar-brand navbar-brand-autodark">
        <img src="{{ asset('doi/assets/branding/maxima.png') }}" width="110" height="32" alt="{{ env('APP_NAME') }}" class="navbar-brand-image">
      </a>
      <a id="btn-closeSidebar" class="ms-auto">
        <i class="ti ti-chevrons-left"></i>
      </a>
    </div>
    {{-- Sidebar header ends --}}

    <div class="navbar-collapse" id="navbar-menu">
      <ul class="navbar-nav pt-lg-3">
        @if(!empty($menuData[1]) && isset($menuData[1]))
          @foreach ($menuData[1]->menu as $menu)
            @switch($menu->type)
              @case('navheader')
                @if(isset($menu->permission))
                  @can($menu->permission)
                    <h5 class="ms-3 mt-2">
                      {{ strtoupper($menu->navheader) }}
                    </h5>
                  @endcan
                @elseif(isset($menu->permission_any))
                  @canany($menu->permission_any)
                    <h5 class="ms-3 mt-2 text-secondary">
                      {{ strtoupper($menu->navheader) }}
                    </h5>
                  @endcanany
                @else
                  <h5 class="ms-3 mt-2">{{ strtoupper($menu->navheader) }}</h5>
                @endif
                @break

              @case('dropdown')
                @if(isset($menu->permission))
                  @can($menu->permission)
                    @include('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu])
                  @endcan
                @elseif (isset($menu->permission_any))
                  @canany($menu->permission_any)
                    @include('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu])
                  @endcanany
                @else
                  @include('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu])
                @endif
                @break

              @default
                @if($menu->type == 'url')
                  <li class="nav-item">
                    <a class="nav-link" href="{{ $menu->url }}" target="_blank">
                      <span class="nav-link-icon d-md-none d-lg-inline-block">
                        <i class="ti ti-{{ $menu->icon }}"></i>
                      </span>
                      <span class="nav-link-title">{{$menu->name}}</span>
                    </a>
                  </li>
                @else
                  @if(isset($menu->permission))
                    @can($menu->permission)
                      @include('_layouts.sections.menu.menu-items.item',['menu' => $menu])
                    @endcan
                  @elseif (isset($menu->permission_any))
                    @canany($menu->permission_any)
                      @include('_layouts.sections.menu.menu-items.item',['menu' => $menu])
                    @endcanany
                  @else
                    @include('_layouts.sections.menu.menu-items.item',['menu' => $menu])
                  @endif
                @endif
            @endswitch
          @endforeach
        @endif
      </ul>
    </div>
  </div>
</aside>


