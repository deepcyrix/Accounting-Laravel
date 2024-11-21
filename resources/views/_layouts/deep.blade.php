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
    @include('_layouts.sections.branding.ico')
    @include('_layouts.sections.branding.title')
    <!-- CSS files -->
    <link rel="stylesheet" href="{{asset('doi/css/core/doi.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/core/tabler-doi.css')}}">
    <link rel="stylesheet" href="{{asset('css/demo.min.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/styles/layouts/combined.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/styles/layouts/prime.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('doi/css/styles/interface/components/breadcrumbs.css')}}">
    <link href="{{ asset('doi/css/themes/theme-dark-custom.css') }}" rel="stylesheet"/>
    @include('_layouts.structure.styles')
    <link rel="stylesheet" href="{{ asset('assets/icons/tabler-icons-3.16.0/webfont/tabler-icons.min.css') }}">
    @livewireStyles
    @livewireScripts
    @yield('vendor-styles')
    @stack('styles')
    @yield('page-styles')
  </head>
  <body data-framework="laravel">
    <div class="page content-tblr">
      @include('_layouts.sections.menu.deep-vertical')
      <div class="overlay"></div>
      @include('_partials.alert-overlay')
      <div id="content" class="page-wrapper">
        @include('_layouts.sections.menu.deep-horizontal')
        @if(!empty($breadcrumbs))
          @include('_layouts.sections.page-header.title-header-actions')
        @else
          @include('_layouts.sections.page-title.container-fluid-header')
        @endif
        <div class="page-body">
          <div class="alert-container" id="alert-con">
            @include('_partials.error-alert')
            @include('_partials.warning-alert')
            @include('_partials.danger-alert')
            @include('_partials.info-alert')
          </div>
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
    @include('_layouts.structure.sidemenu-js')
    @yield('page-scripts')
    @stack('scripts')
  </body>
</html>
