@extends('_layouts.'.userside())

@section('title', $organization->name. ' Accounts Payable Aging Report')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.ap-aging-report.ar-layout')
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
  <div>@include('_partials.forms.search')</div>
  <form class="d-flex d-inline">
    <div class="ps-2">
      <div class="input-icon">
        <span class="input-icon-addon">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><line x1="11" y1="15" x2="12" y2="15" /><line x1="12" y1="15" x2="12" y2="18" /></svg>
        </span>
        <input id="report-date" type="text" name="reportDate" class="form-control pull-right" value="{{ request()->reportDate?? date('M d, Y') }}" />
      </div>
    </div>
    <div class="ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </form>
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
      <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
        <i class="ti ti-file-type-xls icon me-2"></i> Excel
      </a>
      <a class="dropdown-item" href="{{ route('portal.accounts-payable-aging-reports.generatePdf', array_merge(request()->all(), ['category' => 'detailed'])) }}" target="_blank">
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
        <a href="{{ route(userside(). '.accounts-payable-aging-reports.detailedReport') }}" class="nav-link nav-link-title active">
          Detailed
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route(userside(). '.accounts-payable-aging-reports.perVendor') }}" class="nav-link nav-link-title">
          Per Vendor
        </a>
      </li>
    </ul>
  </div>
  <h3 class="fw-normal mb-2">Detailed Accounts Payable Aging Report</h3>
  <div id="tag_container">
    @include('reports.ap-aging-report.detailed.table')
  </div>
</div>

<form id="main-form" method="GET" action="{{ url()->current() }}" style="display: none;">
  <input type="hidden" name="reportDate" id="hidden-report-date">
  <input type="hidden" name="search" id="hidden-search">
</form>
@endsection

@section('modals')
  @include('_partials.modals.export', ['url' => route(userside(). '.accounts-payable-aging-reports.export-detailed')])
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.forms.search-js')
<script>
  $('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });
</script>
<script>
$(document).ready(function() {
  $('#search-model').on('submit', function(e){
    e.preventDefault();
    var category = $('#select_invoices').find(':selected').val();
    var date = $('#report-date').val();
    var search = $('#indexSearch').val();

    // Populate the hidden form with the gathered values
    $('#hidden-select-invoices').val(category);
    $('#hidden-report-date').val(date);
    $('#hidden-search').val(search);

    // Submit the hidden form
    $('#main-form').submit();
  });
  $('#generate-btn').on('click', function(e) {
    e.preventDefault(); // Prevent the default form submission

    // var category = $('#select_invoices').find(':selected').val();
    var date = $('#report-date').val();
    var search = $('#indexSearch').val();

    // Populate the hidden form with the gathered values
    // $('#hidden-select-invoices').val(category);
    $('#hidden-report-date').val(date);
    $('#hidden-search').val(search);

    // Submit the hidden form
    $('#main-form').submit();
  });
});
</script>
@endsection
