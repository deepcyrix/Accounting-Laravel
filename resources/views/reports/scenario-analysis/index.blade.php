@extends('_layouts.'.userside())

@section('title', "Scenario Analysis Report")

@section('vendor-styles')
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
  <link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
  <link href="{{asset('css/tabler-vendors.min.css')}}" rel="stylesheet"/>
@endsection

@section('page-styles')
  <link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/rcff-reports.css') }}">
	@include('reports.aging-report.ar-layout')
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

  .table-scroll {
    overflow-x: auto;
  }
	</style>
@endsection

@section('header-actions')
  <div class="d-flex col-auto ms-auto align-items-center">
    @php
      $hasFilters = collect([
        request()->has('period'),
        request()->filled('report_date'),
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
    <div class="col-auto ms-auto">
      <div class="dropdown ps-2">
        <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-file-export me-2 icon"></i> Export
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          {{-- <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
            <i class="ti ti-file-type-xls icon me-2"></i> Excel
          </a> --}}
          {{-- <a class="dropdown-item" href="{{ route('portal.scenario-analysis.generatePdf', array_merge(request()->all())) }}" target="_blank">
            <i class="ti ti-file-type-pdf icon me-2"></i> PDF
          </a> --}}
          <a href="#" 
            class="dropdown-item" 
            data-bs-toggle="modal" 
            data-bs-target="#exportPdfModal">
            <i class="ti ti-file-type-pdf icon me-2"></i> PDF
          </a>
        </div>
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
        <div class="card mb-4">
          <div class="table-responsive">
            @include('reports.scenario-analysis.table')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('modals')
  {{-- @include('_partials.modals.export', ['url' => route(userside(). '.cash-positions.export',array_merge(request()->all()))]) --}}
  @include('_partials.modals.delete', ['entity' => 'Scenario'])

  <!-- Edit Form -->
  <div class="modal modal-right fade" id="entity-add" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title" id="offcanvasEndLabel"><span id="form-title">Update Scenario Details</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
          <div class="modal-body">
            @csrf
            @method('PATCH')
            <div class="mb-3">
              <label class="form-label required">Scenario Name</label>
              <input type="text" class="form-control" name="name" id="scenario_name" placeholder="e.g. Scenario D" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Description <span class="form-label-description">(optional)</span></label>
              <textarea class="form-control" name="description" id="scenario_description" rows="3" placeholder="Describe this scenario's assumptions or purpose..."></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button id="form-submit-btn" class="btn flex-grow-1 btn-primary me-auto" type="submit">
              Save
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Export PDF Modal -->
  <div class="modal fade" id="exportPdfModal" tabindex="-1" aria-labelledby="exportPdfModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="GET" action="{{ route('portal.scenario-analysis.generatePdf') }}" target="_blank" class="modal-content">
        @foreach(request()->all() as $key => $value)
          @if(is_array($value))
            @foreach($value as $subValue)
              <input type="hidden" name="{{ $key }}[]" value="{{ $subValue }}">
            @endforeach
          @else
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
          @endif
        @endforeach

        <div class="modal-header">
          <h5 class="modal-title" id="exportPdfModalLabel">Export Scenario to PDF</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label for="scenarioSelect" class="form-label">Select Scenario</label>
            <select name="scenario" id="scenarioSelect" class="form-select select2" required>
              <option value="" disabled selected>Select a scenario</option>
              @foreach ($scenarios as $scenario)
                <option value="{{ encrypt($scenario->id) }}">{{ $scenario->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <div class="mb-3">
              <label class="form-check form-switch">
                {{-- <input type="hidden" name="has_breakdowns_excel" value="false"> --}}
                <input 
                  class="form-check-input" 
                  type="checkbox" 
                  name="has_breakdowns"
                >
                <span class="form-check-label">Include Breakdowns?</span>
              </label>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-file-type-pdf me-1"></i> Generate PDF
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('report-filters')
  @livewire('reports.filter-components.period-select', [
    'name' => 'period',
    'options' => [
      'Daily' => 'Daily', 
      'Weekly' => 'Weekly', 
      'Monthly' => 'Monthly', 
      'Quarterly' => 'Quarterly', 
      'Annually' => 'Annually'
    ]
  ])
  @livewire('reports.filter-components.as-of-date-input')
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
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
  <script src="{{ asset('libs/litepicker/dist/litepicker.js') }}"></script>
  <script src="{{ asset ('doi/js/scripts/forms/form-elements.js')}}"></script>
  @include('_partials.modals.delete-js')
@endsection

@section('page-scripts')
<script type="text/javascript">
  // Select2 initializations
  $('#scenarioSelect').select2({
    width: '100%',
    dropdownParent: $('#exportPdfModal')
  });
  $('.sel-project').select2();
</script>
<script>
  $(document).ready(function () {
    $('input[name="report_date"]').daterangepicker({
      singleDatePicker: true,
      showDropdowns: true,
      locale: { format: 'MMM D, YYYY' }
    });
  });
</script>
@include('_particles.print-doc-js', ['entity' => 'Rolling Cash Forecast'])

@endsection
