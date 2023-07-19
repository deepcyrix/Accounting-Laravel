<!doctype html>
<!--
* Tabler - Premium and Open Source dashboard template with responsive and high quality UI.
* @version 1.0.0-beta10
* @link https://tabler.io
* Copyright 2018-2022 The Tabler Authors
* Copyright 2018-2022 codecalm.net Paweł Kuna
* Licensed under MIT (https://github.com/tabler/tabler/blob/master/LICENSE)
-->
<html lang="en" data-assets-path="{{ asset('/')}}">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>@yield('title') | Maxima</title>
    <!-- CSS files -->
    <link rel="icon" type="image/png" href="{{ asset('doi/assets/branding/maxima.ico') }}">
    <link rel="stylesheet" href="{{asset('doi/css/core/doi.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/core/tabler-doi.css')}}">
    <link rel="stylesheet" href="{{asset('css/demo.min.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/styles/layouts/combined.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/styles/layouts/prime.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('doi/css/styles/interface/components/breadcrumbs.css')}}">
    <link href="{{ asset('doi/css/themes/theme-dark-custom.css') }}" rel="stylesheet"/>
    @include('_layouts.structure.styles')
    {{-- <link rel="stylesheet" href="https://unpkg.com/@tabler/icons@latest/iconfont/tabler-icons.min.css"> --}}
    {{-- <link rel="stylesheet" href="https://unpkg.com/@tabler/icons@1.114.0/iconfont/tabler-icons.min.css"> --}}
    <link rel="stylesheet" href="{{ asset('assets/icons/tabler-icons-2.20.0/webfont/tabler-icons.min.css') }}">
    @yield('vendor-styles')
    @stack('styles')
    @yield('page-styles')
  </head>
  <body data-framework="laravel">
    <div class="page content-tblr">
      @include('_layouts.sections.menu.deep-vertical')
      {{-- @include('layouts.sections.navbar.navbar-functions') --}}
      <div class="overlay"></div>
      <div id="content" class="page-wrapper">

        @include('_layouts.sections.menu.deep-horizontal')
        {{-- @include('_layouts.sections.menu.hover-menu') --}}
        @if(!empty($breadcrumbs))
          @include('_layouts.sections.breadcrumb.arrow')
        @else
          @include('_layouts.sections.page-title.container-fluid-header')
        @endif
        <div class="page-body">
          @yield('content')
        </div>

       @include('_layouts.sections.footer.footer-fluid')
      </div>
    </div>

    @yield('modals')

    @yield('offcanvas')

    @routes
    @include('_layouts.structure.scripts')

    @yield('vendor-scripts')

    @stack('scripts')

    @yield('page-scripts')


<script type="text/javascript">
  $(document).ready(function () {

        // function showHoverMenu() {
        //     document.getElementById("hover-menu").style.left = "0";
        //     document.getElementById("card-hover").style.display = "block";
        //     // document.getElementById("hover-menu").style.height = "100%";
        // }

        // function hideHoverMenu() {
        //     document.getElementById("hover-menu").style.left = "-15rem";
        //     document.getElementById("hover-menu").style.transition = "all 0.15s ease";
        // }

        // document.getElementById("btn-openSidebar").onmouseover = function() { showHoverMenu(); disableScroll()};
        // document.getElementById("btn-openSidebar").onmouseout = function() { hideHoverMenu()};
        // document.getElementById("hover-menu").onmouseover = function() { showHoverMenu();};
        // document.getElementById("hover-menu").onmouseout = function() { hideHoverMenu();};

        // $('#hover-menu').on('mouseover', function () {
        //     $('body').addClass('stop-scrolling');
        // });
        // $('#hover-menu').on('mouseout', function () {
        //     $('body').removeClass('stop-scrolling');
        // });

        $('#btn-openSidebar').on('click', function () {
            $('.navbar-vertical, #content').addClass('active');
            $(this, '#hover-menu').hide();
            localStorage.setItem('sidebarMenuState', 'open');
        });

        if (localStorage.getItem('sidebarMenuState') == 'open') {
            $('.navbar-vertical, #content').addClass('active');
            // remove transitions\
            $('#btn-openSidebar').hide();
        }

        $('#btn-closeSidebar').on('click', function () {
            $('.navbar-vertical, #content').removeClass('active');
            $('#btn-openSidebar').show();
            localStorage.setItem('sidebarMenuState', 'close');
        });

        if (localStorage.getItem('sidebarMenuState') == 'close') {
            $('.navbar-vertical, #content').removeClass('active');
            $('#btn-openSidebar').show();
        }
    });
</script>

  </body>
</html>
