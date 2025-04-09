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
    <link href="{{ asset('doi/css/themes/theme-dark-custom.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/modals.css') }}">
    @include('_layouts.structure.styles')
    <link rel="stylesheet" href="{{ asset('assets/icons/tabler-icons-3.16.0/webfont/tabler-icons.min.css') }}">
    @livewireStyles
    @livewireScripts
    @yield('vendor-styles')
    @stack('styles')
    @yield('page-styles')
    <style >
      .input-right-radius{
        border-radius: 0px 4px 4px 0px !important;
      }
      .was-validated .form-select:invalid + .select2-container--default .select2-selection--single{
        border: 1px solid red !important;
      }
      .was-validated .form-select:valid + .select2-container--default .select2-selection--single{
        border: 1px solid #2fb344 !important;
      }
      /* custom toast */
      .alert-container{
        padding: 0px 2em;
        width: 100%;
        display: flex;
        justify-content: end;
        align-items: end;
        flex-direction: column;
      }
      .toast{
        background:
      }
      select{
        height: 36px;
      }
      .select2-container--classic .select2-selection--single,
      .select2-container--default .select2-selection--single{
        min-height: 36px;
      }
      .disabled-tbl-action{
        text-decoration: none !important;
        /* color: #9ea3aa; */
        color: #b4b7ba;
      }
      .disabled-tbl-action:hover{
        text-decoration: none !important;
        /* color: #9ea3aa; */
        color: #b4b7ba;
      }
      .text-hover:hover{
        color: #D53839;
      }
      @media print {
        #company-header .flex-column,
        #company-header .flex-md-row {
          flex-direction: row !important;
        }
        
        #company-header .text-center,
        #company-header .text-lg-start {
          text-align: left !important;
        }
        
        /* Ensure all company sections keep their desktop widths */
        #company-identity, #company-info, #company-address {
          width: 33.33% !important;
        }
        #form-printable [class*="col-sm-"],
        #form-printable [class*="col-md-"] {
          width: auto !important;
        }
        
        /* Use the large screen column sizes instead */
        #form-printable .col-lg-9 { width: 75% !important; }
        #form-printable .col-lg-3 { width: 25% !important; }
        
        /* If no large screen class exists, use medium screen sizes as fallback */
        #form-printable .col-md-2:not([class*="col-lg"]) { width: 16.666% !important; }
        #form-printable .col-md-3:not([class*="col-lg"]) { width: 25% !important; }
        #form-printable .col-md-6:not([class*="col-lg"]) { width: 50% !important; }
        #form-printable .col-md-9:not([class*="col-lg"]) { width: 75% !important; }
        
        /* Reset all responsive text alignments */
        #form-printable [class*="text-sm-"],
        #form-printable [class*="text-md-"] {
          text-align: inherit !important;
        }
        
        /* Apply large screen text alignments */
        #form-printable .text-lg-end { text-align: right !important; }
        #form-printable .text-lg-start { text-align: left !important; }
        #form-printable .text-lg-center { text-align: center !important; }
        
        /* Ensure rows display as flex */
        #form-printable .row { 
          display: flex !important; 
          flex-direction: row !important;
        }
        .pagebreak {
          page-break-before: always;
        } /* page-break-after works, as well */
      }
    </style>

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

        @include('_layouts.sections.page-header.title-header-actions')

        {{-- @if(!empty($breadcrumbs))
          @include('_layouts.sections.breadcrumb.arrow')
        @else
          @include('_layouts.sections.page-title.container-fluid-header')
        @endif --}}
        <div class="page-body">
          {{-- <div class="alert-container" id="alert-con">
            @include('_partials.error-alert')
            @include('_partials.warning-alert')
            @include('_partials.danger-alert')
            @include('_partials.info-alert')
          </div> --}}
          @yield('content')
        </div>
       @include('_layouts.sections.footer.footer-fluid')
      </div>
    </div>

    @yield('modals')
    @stack('modals-push')

    @yield('offcanvas')

    @routes()
    @include('_layouts.structure.scripts')

    @yield('vendor-scripts')
    @stack('scripts')
    @yield('page-scripts')
  </body>
</html>
