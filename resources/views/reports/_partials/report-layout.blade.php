<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $reportTitle }}</title>
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Azeret+Mono:400,500,600,700&display=swap">
    <link rel="shortcut icon" type="image/png" href="{{ asset('doi/assets/branding/maxima.ico') }}">
    <style type="text/css">
      body {
        font-family: Poppins, sans-serif;
        color-adjust: exact;
      }
      table {
        border-collapse: separate;
        border-spacing: 0 5px;
        width: 100%;
        white-space: nowrap;
      }
      thead th {
        background-color: #0b3a7e;
        color: #fff;
        font-size: 11px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        line-height: 1.6;
        white-space: nowrap;
        padding: 8px 0;
      }
      thead {
        display: table-header-group;
      }
      tfoot {
        display: table-footer-group;
        page-break-before: avoid;
        page-break-inside: avoid;
      }
      tbody {
        display: table-row-group;
      }
      th > a {
        color: #fff;
        text-decoration: none;
        cursor: default;
      }
      a.show-record {
        font-family: 'Azeret Mono', monospace;
        text-decoration: none;
        color: #000;
        cursor: default;
      }
      td#grand-total {
        color: #0b3a7e;
        font-weight: bold;
      }
      th#grand-total, td#grand-total {
        border-left: 1px solid #ededed;
      }
      td {
        border-bottom: 1px solid #dae4ef;
        padding: 0 10px;
      }
      td, th {
          word-wrap: break-word; /* Breaks long words onto the next line */
          white-space: normal; /* Allows text to wrap normally */
          max-width: 200px; /* Optional: Define a max-width to force wrapping */
          padding: 8px;
      }
      tfoot td {
        border-top: 1px solid #0c3a7e;
        border-bottom: 4px double #0c3a7e;
        color: #0b3a7e;
        font-weight: bold;
        padding: 7px 0;
      }
      tbody.summary > tr {
        border-bottom: transparent;
      }
      tbody > tr {
        border-bottom: 1px solid #dae4ef;
      }
      /* thead th:last-child {
        text-align: center;
      }
      td:last-child {
        text-align: right;
      } */
      td.no-entries-print {
        text-align: center;
        padding: 0.5em 0;
      }

      .text-start {
        text-align: left;
      }
      .text-center {
        text-align: center;
      }
      .text-end {
        text-align: right;
      }

      .fs-5 {
        font-size: 13px;
        font-weight: normal;
      }

      .fs-6 {
        font-size: 10px;
        font-weight: normal;
      }
      .report-header {
        display: -moz-box;
        display: -webkit-box;
        display: -ms-flexbox;
        display: box;
        align-items: left;
        justify-content: space-between;
        margin: 20px 0;
        color: #0b3a7e;
      }
      .logo-container {
        flex-shrink: 0;
      }
      .report-info {
        text-align: left;
      }
      .report-title {
        margin: 0;
        font-size: 18px;
        font-weight: bold;
      }
      .report-date {
        font-size: 14px;
      }

      .text-green {
        color: #2fb344 !important;
      }

      .text-yellow {
        color: #f59f00 !important;
      }

      .text-primary {
        color: rgb(32, 107, 196;) !important;
      }

      .text-pink {
        color: #d6336c !important;
      }

      .text-muted {
        color: #626976 !important;
      }

      @page { margin: 230px 50px; }
      #header { position: fixed; left: 0px; top: -180px; right: 0px; height: 150px; text-align: left; }
      #footer { position: fixed; left: 0px; bottom: -180px; right: 0px; height: 150px; }
      #footer .pageNumber:after {  
        content: counter(page); 
      }
      #footer .totalPages:after {
        content: counter(pages);
      }
    </style>
  </head>
  <body>
    <div class="report-header" id="header">
      <div class="logo-container" style="padding-bottom: 30px">
        <img class="print-logo" id="client_logo" src="{{ getSftpStaticFile($organization->logo) }}" alt="Company Logo" height="60">
      </div>
      <div class="report-info">
        <h3 class="report-title">{{ $reportTitle }}</h3>
        @if (request()->extra_details)
          @foreach (request()->extra_details as $title => $description)
            <span class="report-date">{{ $description }}</span>
            <br>
          @endforeach
        @endif
        {{-- <span class="report-date">{{ request()->reportDate ?? '' }}</span> --}}
      </div>
    </div>
    @include('reports._partials.report-footer')
    <div class="content-wrapper" id="content" style="margin-top: 2em">
      @include($documentView)
    </div>
  </body>
</html>
