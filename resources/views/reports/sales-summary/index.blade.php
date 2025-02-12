@extends('_layouts.'.userside())

@section('title', $organization->name. ' Sales Summary Report')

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
  .text-primary-dark { color: #153265; }
  .text-primary-light { color: #5ab6f0; }
  .project-label {
    color: #15598f !important;
  }
  th.project-label {
    text-align: left;
    background-color: #e3effb !important;
    text-transform: none !important;
    color: #15598f !important;
    border-bottom: 2px double var(--tblr-primary);
  }
  #select-project .select2-selection,
  #select-view .select2-selection {
    border-top-left-radius: 0 !important;
    border-bottom-left-radius: 0 !important;
  }
  .w-sel-view {width: 290px}
  .w-sel-bank {width: 235px}
  .sel-project {width: 300px}
  .range-date {width: 240px}
  .w-sel-view-allp {width: 180px}
  .w-sel-view-pp {width: 150px}
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
  <div>@include('_partials.forms.search')</div>
  <div class="dropdown ps-2">
    <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
      <i class="ti ti-file-export me-2 icon"></i> Export
    </button>
    <div class="dropdown-menu dropdown-menu-end">
      <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
        <i class="ti ti-file-type-xls icon me-2"></i> Excel
      </a>
      <a class="dropdown-item" href="{{ route('portal.sales-summaries.generatePdf', array_merge(request()->all(), ['category' => 'detailed'])) }}" target="_blank">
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

  <div class="row">
    <div id="rcff-report-table" class="row">
      <div class="col-lg-12">
        <div class="d-flex mb-3">
          <h3 class="fw-normal">Sales Summary Report</h3>
        </div>
        <form class="d-flex d-inline" method="GET" action="{{ route('portal.sales-summaries.index', array_merge(request()->all())) }}">
          @csrf
          <div class="d-flex my-3">
            <div class="col-auto">
              <div id="select-inv" class="input-group mb-2">
                <span class="input-group-text">
                  <span class="subheader">Select Invoices to View:</span>
                </span>
                <select class="form-select" name="select_invoices" id="select_invoices">
                  <option value=""
                  {{ request()->select_invoices == '' ? 'selected' : '' }}>
                    All
                  </option>
                  <option value="sales"
                  {{ request()->select_invoices == 'sales' ? 'selected' : '' }}>
                    Sales Invoice
                  </option>
                  <option value="service"
                  {{ request()->select_invoices == 'service' ? 'selected' : '' }}>
                    Service Invoice
                  </option>
                  <option value="progress-billing"
                  {{ request()->select_invoices == 'progress-billing' ? 'selected' : '' }}>
                    Progress Billing Invoice
                  </option>
                </select>
              </div>
            </div>
            <div class="col-auto ps-2">
              <div class="input-icon">
                <span class="input-icon-addon">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><line x1="11" y1="15" x2="12" y2="15" /><line x1="12" y1="15" x2="12" y2="18" /></svg>
                </span>
                <input type="text" id="period_range" name="period_range" class="form-control" value="{{ request()->period_range }}" />
              </div>
            </div>
            <div class="col-auto ps-2">
              <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
                <i class="ti ti-report icon"></i> Generate
              </button>
            </div>
          </div>
        </form>
        <div class="card mb-4">
          <div class="table-responsive">
            @include('reports.sales-summary.table')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<form id="main-form" method="GET" action="{{ url()->current() }}" style="display: none;">
  <input type="hidden" name="select_invoices" id="hidden-select-invoices">
  <input type="hidden" name="period_range" id="hidden-report-date">
  <input type="hidden" name="search" id="hidden-search">
</form>
@endsection

@section('modals')
  @include('_partials.modals.export', ['url' => route(userside(). '.sales-summaries.export',array_merge(request()->all()))])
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
  // Date Range initialization
  var periodRange = '{{ request()->period_range }}';
  var startDate = periodRange ? moment(periodRange.split(' - ')[0]) :  moment().subtract(5, 'year');
  var endDate = periodRange ? moment(periodRange.split(' - ')[1]) : moment();

  $('input[name="period_range"]').daterangepicker({
    startDate: startDate,
    endDate: endDate,
    maxSpan: {
        "days": 3653
    },
  });
</script>
<script>
  $('#select_invoices').on('change', function(e){
    // const formAction = "{{ route('portal.aging-reports.index', array_merge(request()->all())) }}";
    // $('#detailed-form').attr('action', formAction);
    var category = $('#select_invoices').find(':selected').val();
    var date = $('#period_range').val();
    var search = $('#indexSearch').val();

    // $('#detailed-form').submit();

    // Populate the hidden form with the gathered values
    $('#hidden-select-invoices').val(category);
    $('#hidden-report-date').val(date);
    $('#hidden-search').val(search);

    // Submit the hidden form
    $('#main-form').submit();
  });
</script>
<script>
  $(document).ready(function() {
    $('#search-model').on('submit', function(e){
      e.preventDefault();
      var category = $('#select_invoices').find(':selected').val();
      var date = $('#period_range').val();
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
  
      var category = $('#select_invoices').find(':selected').val();
      var date = $('#period_range').val();
      var search = $('#indexSearch').val();
  
      // Populate the hidden form with the gathered values
      $('#hidden-select-invoices').val(category);
      $('#hidden-report-date').val(date);
      $('#hidden-search').val(search);
  
      // Submit the hidden form
      $('#main-form').submit();
    });
  });
</script>
@endsection
