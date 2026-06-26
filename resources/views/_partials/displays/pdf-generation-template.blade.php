<!doctype html>
<html lang="en" data-assets-path="{{ public_path('/') }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    @include('_layouts.sections.branding.ico')
    <title>View Document</title>
    @php
      $baseUrl = env('STAGING_MAXIMA_URL') ?? config('app.url');
    @endphp
    {{-- <link rel="stylesheet" href="{{ $baseUrl }}/doi/css/core/tabler-doi.css">
    <link rel="stylesheet" type="text/css" href="{{ $baseUrl }}/doi/css/styles/pages/sales-order.css">
    <link rel="stylesheet" type="text/css" href="{{ $baseUrl }}/doi/css/styles/pages/inflows/forms.css">
    <link rel="stylesheet" type="text/css" href="{{ $baseUrl }}/doi/css/styles/pages/outflows.css">
    <link rel="stylesheet" href="{{ $baseUrl }}/doi/css/styles/pages/doc-headers.css"> --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comforter&display=swap" rel="stylesheet">
    {{-- Martian Mono font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Martian+Mono:wght@100..800&display=swap" rel="stylesheet">
    <style>
      @font-face {
        font-family: 'Comforter';
        src: url("data:font/truetype;charset=utf-8;base64,{{ base64_encode(file_get_contents(public_path('assets/Comforter-Regular.ttf'))) }}") format('truetype');
        font-weight: normal;
        font-style: normal;
      }
    /* document-stamp */
      .title-approve {
        background: #fff;
        margin-bottom: -10px;
        z-index: 999 !important;
        opacity: 1.0;
      }
      .approval-body { padding: 8px 13px; }
      .sign-name {
        font-family: "Comforter", cursive;
        font-size: 2.45em;
        font-weight: 200;
      }
      .sign-line {
        border-top: 1px solid black;
        margin-top: -7px;
        margin-left: 22px;
        padding-bottom: 12px;
      }
      .approval-id {
        font-family: "Martian Mono", monospace;
        font-size: 1em;
        font-weight: 400;
      }
    /* acknowledgement-receipts */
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

    <!-- Directly added the CSS as Inline, External CSS on Cloudflare is not a guarantee -->
    @include('_partials.displays.inline-css.doc-headers')
    @include('_partials.displays.inline-css.sales-order')
    @include('_partials.displays.inline-css.inflows')
    @include('_partials.displays.inline-css.outflows')
    @include('_partials.displays.inline-css.tabler-doi')
  </head>
  <body data-framework="laravel">
    <div class="page content-tblr">
      <div class="overlay"></div>
      <div class="page-wrapper">
        <div class="page-body">
          @include($documentView)
        </div>
      </div>
    </div>
    
  </body>
</html>

