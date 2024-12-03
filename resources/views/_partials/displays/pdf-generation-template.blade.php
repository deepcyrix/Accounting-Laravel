<!doctype html>
<html lang="en" data-assets-path="{{ asset('/') }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    @include('_layouts.sections.branding.ico')
    <title>View Document</title>
    <link rel="stylesheet" href="{{ asset('doi/css/core/tabler-doi.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/sales-order.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
    <link rel="stylesheet" href="{{ asset('doi/css/styles/pages/doc-headers.css') }}"> 
    <style type="text/css">
      #ack-report-preview h1.doc-title {
        font-weight: 800;
      }
      #ack-code {
        font-size: 1.2em;
        font-weight: 500;
      }
      #ack-rep-body {
        padding: 0 4em;
      }
      #ack-footer {
        border-top: 2px dotted grey;
        color: grey;
      }
    </style>
  </head>
  <body data-framework="laravel">
    @include($documentView)
  </body>
</html>

