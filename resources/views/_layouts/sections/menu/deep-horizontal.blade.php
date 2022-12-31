<header class="navbar navbar-expand-md navbar-light d-print-none">
  <div class="container-fluid">

    {{-- Open sidebar button --}}
    <a id="btn-openSidebar">
      <i class="hover-collapse ti ti-align-justified"></i>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
    </h1>
    @include('_layouts.sections.menu.menu-items.menu-tools')
    <div class="collapse navbar-collapse" id="navbarSupportedContent" {{-- id="navbar-menu" --}}>
      <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
        <ul class="navbar-nav">
          @if(!empty($menuData[0]) && isset($menuData[0]))
            @foreach ($menuData[0]->menu as $menu)
              @switch($menu->type)
                @case('navheader')
                  @if(isset($menu->frole))
                    @if(auser()->frole() == $menu->frole || auser()->frole() == 'Administrator' || auser()->frole() == 'CEO')
                      <h5 class="ms-3 mt-2"> {{ strtoupper($menu->navheader) }}</h5>
                    @endif
                  @else
                    <h5 class="ms-3 mt-2"> {{ strtoupper($menu->navheader) }}</h5>
                  @endif
                  @break

                @case('dropdown')
                  @if(isset($menu->frole))
                    @if(auser()->frole() == $menu->frole || auser()->frole() == 'Administrator' || auser()->frole() == 'CEO')
                      @include('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu])
                    @endif
                  @else
                    @include('_layouts.sections.menu.menu-items.dropdown',['menu' => $menu])
                  @endif
                  @break

                @default
                  @if(isset($menu->frole))
                    @if(auser()->frole() == $menu->frole || auser()->frole() == 'Administrator' || auser()->frole() == 'CEO')
                      @include('_layouts.sections.menu.menu-items.item',['menu' => $menu])
                    @endif
                  @else
                    @include('_layouts.sections.menu.menu-items.item',['menu' => $menu])
                  @endif
              @endswitch
            @endforeach
          @endif
        </ul>
      </div>
    </div>
  </div>
</header>
