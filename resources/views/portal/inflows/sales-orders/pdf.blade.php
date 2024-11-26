<!doctype html>
<html lang="en" data-assets-path="{{ asset('/')}}">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    @include('_layouts.sections.branding.ico')
    <link rel="stylesheet" href="{{asset('doi/css/core/tabler-doi.css')}}">
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/sales-order.css')}}">
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
  </head>
  <body data-framework="laravel">
	@include('portal.inflows.sales-orders.document')
  </body>
</html>
