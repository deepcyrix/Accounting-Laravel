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
    <title>@yield('title') | {{ env('APP_NAME') }}</title>
    <!-- CSS files -->
    <link rel="icon" type="image/png" href="{{ asset('doi/assets/branding/maxima.ico') }}">
    <link rel="stylesheet" href="{{asset('doi/css/core/doi.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/core/tabler-doi.css')}}">
    <link rel="stylesheet" href="{{asset('css/demo.min.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/styles/layouts/combined.css')}}">
    <link href="{{ asset('doi/css/themes/theme-dark-custom.css') }}" rel="stylesheet"/>
    @include('_layouts.structure.styles')
    {{-- <link rel="stylesheet" href="https://unpkg.com/@tabler/icons@latest/iconfont/tabler-icons.min.css"> --}}
    {{-- <link rel="stylesheet" href="https://unpkg.com/@tabler/icons@1.119.0/iconfont/tabler-icons.min.css"> --}}
    <link rel="stylesheet" href="{{ asset('assets/icons/tabler-icons-3.16.0/webfont/tabler-icons.min.css') }}">
    @livewireStyles
    @livewireScripts
    @yield('vendor-styles')
    @yield('page-styles')
  </head>
  <body data-framework="laravel">
    <div class="page content-tblr">
      @if (auser()->type == 'deepend')
        @include('_layouts.sections.menu.deep-vertical')
      @endif
      @include('_layouts.sections.menu.portal-menu')
      <div class="overlay"></div>
      <div class="page-wrapper">
        @include('_partials.alert-overlay')
        <div class="page-body" style="padding-top:55px">
          {{-- <div class="alert-container" id="alert-con">
            @include('_partials.error-alert')
            @include('_partials.warning-alert')
            @include('_partials.danger-alert')
            @include('_partials.info-alert')
          </div> --}}
          @yield('content')
        </div>
        {{-- <div class="page-body">
          @yield('content')
        </div> --}}
       @include('_layouts.sections.footer.footer-fluid')
      </div>
    </div>

    @yield('modals')

    @yield('offcanvas')

    @routes
    @include('_layouts.structure.scripts')

    @yield('vendor-scripts')

    @yield('page-scripts')
    @stack('scripts')
  </body>
</html>
