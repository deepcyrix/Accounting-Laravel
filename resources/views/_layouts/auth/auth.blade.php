<!doctype html>
<!--
* Tabler - Premium and Open Source dashboard template with responsive and high quality UI.
* @version 1.0.0-beta9
* @link https://tabler.io
* Copyright 2018-2022 The Tabler Authors
* Copyright 2018-2022 codecalm.net Paweł Kuna
* Licensed under MIT (https://github.com/tabler/tabler/blob/master/LICENSE)
-->
<html lang="en">
  <head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
  <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
  <title>@yield('title')</title>
  <!-- CSS files -->
  {{-- <link href="{{ asset('css/tabler.min.css') }}" rel="stylesheet"/> --}}
  <link href="{{ asset('css/demo.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('doi/css/core/tabler-doi.css') }}" rel="stylesheet"/>

  @yield('page-styles')
  </head>
  <body{{--  class="border-top-wide border-primaryd-flex flex-column" --}}>
    {{-- <div class="page page-center">
      <div class="container-tight"> --}}
    @yield('content')
      {{-- </div>
    </div> --}}
    {{-- @yield('modals') --}}
    <!-- Libs JS -->
    <!-- Tabler Core -->
    <script src="{{asset('doi/js/core/jquery.min.js')}}"></script>
    <script src="{{ asset ('js/tabler.min.js') }}" defer></script>
    <script src="{{ asset ('js/demo.min.js') }}" defer></script>
    @yield('page-scripts')
  </body>
</html>