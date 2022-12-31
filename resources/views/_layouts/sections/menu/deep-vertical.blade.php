<aside class="navbar navbar-vertical navbar-expand-lg navbar-transparent">
  <div class="container-fluid">
 
    {{-- Sidebar header starts --}}
    <div id="sidebar-header" class="d-flex align-items-center">
      <a href="." class="navbar-brand navbar-brand-autodark">
        <img src="{{ asset('doi/assets/branding/prime-logo.png') }}" width="110" height="32" alt="Prime91" class="navbar-brand-image">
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
                @else
                  <h5 class="ms-3 mt-2">{{ strtoupper($menu->navheader) }}</h5>
                @endif
                @break

              @case('dropdown')
                @if(isset($menu->permission))
                  @can($menu->permission)
                    @include('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu])
                  @endcan
                @else
                  @include('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu])
                @endif
                @break

              @default
                @if(isset($menu->permission))
                  @can($menu->permission)
                    @include('_layouts.sections.menu.menu-items.item',['menu' => $menu])
                  @endcan
                @else
                  @include('_layouts.sections.menu.menu-items.item',['menu' => $menu])
                @endif
            @endswitch
          @endforeach
        @endif
      </ul>
    </div>
  </div>
</aside>


