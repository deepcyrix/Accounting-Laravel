<!doctype html>
<html lang="en" data-assets-path="{{ asset('/') }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    @include('_layouts.sections.branding.ico')
    <title>Export PDF</title>

    <!-- <link rel="stylesheet" href="{{ asset('doi/css/core/tabler-doi.min.css') }}"> -->
    <!-- Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Azeret Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Azeret+Mono:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- Chivo Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chivo+Mono:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- <link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/rcff-reports.css') }}"> -->
    <!-- @include('reports.aging-report.ar-layout') -->
    <style>
      body {
        /*font-family: "Azeret Mono", monospace;*/
        font-family: "Poppins", sans-serif;
        -webkit-print-color-adjust: exact !important;
      }
      table {
        border-collapse: separate;
        border-spacing: 0 5px !important;
        width: 100%;
        white-space: nowrap;
      }
      thead th {
        background-color: #0b3a7e !important;
        color: #fff;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        line-height: 1.6;
        white-space: nowrap;
        padding-top: 8px;
        padding-bottom: 8px;
      }
      thead {
        display: table-header-group;
      }

      tfoot {
        display: table-row-group;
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
        font-family: "Azeret Mono", monospace;
        text-decoration: none;
        color: #000;
        cursor: default !important;
      }
      td#grand-total {
        color: #0b3a7e;
        font-weight: 600 !important;
      }
      th#grand-total, td#grand-total { border-left: 1px solid #ededed}
      td {
        border-bottom: 1px solid #dae4ef !important;
        padding: 0 10px !important;
      }
      tfoot td {
        border-top: 0.097rem solid #0c3a7e !important;
        border-bottom: 4px double #0c3a7e !important;
        color: #0b3a7e;
        font-weight: 600 !important;
        padding-top: 7px;
        padding-bottom: 7px;
      }
      tbody.summary > tr {
        border-bottom: transparent !important;
      }
      tbody > tr:not(tbody.summary > tr) {
        border-bottom: 1px solid #dae4ef;
      }
      thead th:last-child {
        text-align: center;
      }
      td:last-child {
        text-align: right;
      }
      td.no-entries-print {
        text-align: center;
        padding: 0.5rem 0 0.65rem;
      }
      .text-center {
        text-align: center;
      }
      .text-end {
        text-align: right;
      }
      .fs-6 {
        font-size: 0.625rem !important;
        font-weight: normal;
      }  
      .report-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 1.25rem 0; 
        color: #0b3a7e
      }
      .logo-container {
        flex-shrink: 0;
      }
      .report-info {
        text-align: left;
      }
      .report-title {
        margin: 0;
        font-size: 1.45rem
        font-weight: bold;
      }
      .report-date {
        font-size: 0.9rem; 
      }
    </style>
  </head>
  <body data-framework="laravel">
    <div class="report-header">
      <div class="report-info">
        <h3 class="report-title">Aging Report</h3>
        <span class="report-date">December 12, 2024</span>
      </div>
      <div class="logo-container">
        <img class="print-logo" id="client_logo" src="{{ getSftpStaticFile($organization->logo) }}" alt="Company Logo" height="60px" />
      </div>
    </div>
    <div class="content-wrapper">
      @include($documentView)
    </div>
  </body>
</html>