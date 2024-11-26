<!doctype html>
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
    {{-- <link rel="stylesheet" href="{{asset('css/demo.min.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/styles/layouts/combined.css')}}">
    <link rel="stylesheet" href="{{asset('doi/css/styles/layouts/prime.css')}}"> --}}
    {{-- @include('_layouts.structure.styles') --}}
    <link rel="stylesheet" href="{{ asset('assets/icons/tabler-icons-3.16.0/webfont/tabler-icons.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/sales-order.css')}}">
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
{{--     <style>
    @page {
        margin: 10mm 20mm 30mm 40mm; /* Top, right, bottom, left */
    }
</style> --}}

  </head>
  <body data-framework="laravel">
	@include('portal.inflows.sales-orders.document')
  </body>
</html>
