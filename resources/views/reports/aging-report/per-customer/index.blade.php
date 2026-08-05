@extends('_layouts.'.userside())

@section('title', $organization->name. ' Account Receivables Aging Report')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
  @php
    $hasFilters = collect([
        request()->has('search'),
        request()->filled('reportDate'),
        request()->has('categories') && is_array(request()->get('categories')) && count(request()->get('categories')) > 0
    ])->contains(true);
  @endphp
  <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }}" 
    data-bs-toggle="offcanvas" 
    href="#filtercanvas" 
    role="button" 
    aria-controls="offcanvasEnd">
    <i class="ti ti-filter icon mx-0"></i>
  </a>
  {{-- <div class="ps-2">
    <a data-bs-toggle="modal" data-bs-target="#entity-export" class="btn btn-outline-primary mx-1">
      <i class="ti ti-database-export me-1"></i> Export
    </a>
  </div> --}}
  <div class="dropdown ps-2">
    <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
      <i class="ti ti-file-export me-2 icon"></i> Export
    </button>
    <div class="dropdown-menu dropdown-menu-end">
      <a class="dropdown-item cursor-pointer" data-bs-target="#entity-export" data-bs-toggle="modal">
        <i class="ti ti-file-type-xls icon me-2"></i> Excel
      </a>
      <a class="dropdown-item" href="{{ route('portal.aging-reports.generatePdf', array_merge(request()->all(), ['category' => 'perCustomer'])) }}" target="_blank">
        <i class="ti ti-file-type-pdf icon me-2"></i> PDF
      </a>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
<div class="alert-container d-flex justify-content-end p-0" id="alert-con">
  @include('_partials.error-alert')
  @include('_partials.warning-alert')
  @include('_partials.danger-alert')
  @include('_partials.info-alert')
</div>

  <div class="aging-report-tabs">
    <ul class="nav nav-tabs-primary tabs-line mb-3">
      <li class="nav-item ">
        <a href="{{ route(userside(). '.aging-reports.detailedReport') }}" class="nav-link nav-link-title">
          Detailed
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route(userside(). '.aging-reports.perCustomer') }}" class="nav-link nav-link-title active">
          Per Customer
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route(userside(). '.aging-reports.statement') }}" class="nav-link nav-link-title">
          Statement of Account
        </a>
      </li>
    </ul>
  </div>

  <h3 class="fw-normal mb-2">Per Customer Aging Report</h3>
  <div id="tag_container">
    @include('reports.aging-report.per-customer.table')
  </div>
</div>
@endsection

@section('modals')
  @include('_partials.modals.export', ['url' => route(userside(). '.aging-reports.export-per-customer',array_merge(request()->all()))])
@endsection

@push('report-filters')
  @livewire('components.search-input', [
    'placeholder' => 'Search...',
    'name' => 'search',
    'table_type' => 'normal'
  ])

  {{-- @livewire('components.as-of-date-input', [
    'title' => 'As Of Date filter',
    'name' => 'report_date',
    'label_name' => 'As Of Date',
    'value' => request('report_date', now()->format('Y-m-d')),
    'table_type' => 'normal'
  ]) --}}

  @livewire('components.status-select', [
    'label_name' => 'Select Invoices to view',
    'name' => 'select_invoices',
    'options' => [
        '' => 'All',
        'sales' => 'Sales Invoice',
        'service' => 'Service Billing',
        'progress-billing' => 'Progress Billing Invoice'
    ],
    'selected' => request()->get('select_invoices') ?? '',
    'table_type' => 'normal'
  ])

  @livewire('reports.filter-components.as-of-date-input', [
    'name' => 'report_date'
  ])
  {{-- @livewire('reports.filter-components.invoice-to-view-select') --}}
  @livewire('reports.filter-components.category-filter')
@endpush

@section('offcanvas')

  <div class="offcanvas offcanvas-end" id="filtercanvas" tabindex="-1">
    <div class="offcanvas-header">
      <h2 class="offcanvas-title">Filter</h2>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
      <form action="{{ url()->current() }}" method="GET">
        @csrf

        <!-- Filter slots (from pushed filters) -->
        @stack('report-filters')

        <div class="offcanvas-footer border-top mt-3 pt-2">
          <button class="btn btn-outline-secondary" type="reset" data-bs-dismiss="offcanvas">
            Dismiss
          </button>
          <button class="btn btn-primary float-end" type="submit" data-bs-dismiss="offcanvas">
            Generate
          </button>
        </div>
      </form>
    </div>
  </div>

@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
@endsection

@section('page-scripts')
<script>

  document.addEventListener("DOMContentLoaded", function() {
  // Get the table and rows
  var table = document.getElementById("ar-per-cust");
  var tbody = table.querySelector("tbody");
  var rows = Array.from(tbody.querySelectorAll("tr"));

  // Sort the rows based on the total amount
  // rows.sort(function(a, b) {
  //   var totalA = parseFloat(a.querySelector(".ar-total-amt").textContent.replace(/[^0-9.-]+/g, ""));
  //   var totalB = parseFloat(b.querySelector(".ar-total-amt").textContent.replace(/[^0-9.-]+/g, ""));
  //   return totalB - totalA; // Sort in descending order
  // });

  // Remove existing rows from the table
  rows.forEach(function(row) {
    tbody.removeChild(row);
  });

  // Append the sorted rows back to the table
  rows.forEach(function(row) {
    tbody.appendChild(row);
  });
});

</script>
@endsection
