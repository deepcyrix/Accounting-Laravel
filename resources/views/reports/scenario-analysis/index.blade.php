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
  	<form>
  		<div id="rcff-report" class="btn-list">
		</div>
  	</form>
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
        <form>
          @csrf
          <div class="d-flex my-3">
            <div class="col-auto ps-2">
              <div class="input-group mb-2">
                <span class="input-group-text">
                  <span class="subheader">Period:</span>
                </span>
                <select id="select-period" name="period" class="form-select">
                  @php
                    $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
                    $selectedPeriod = request()->input('period');
                  @endphp
                  @foreach($periods as $periodx)
                    <option {{ $selectedPeriod == $periodx ? 'selected' : '' }}>{{ $periodx }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-auto ps-2">
              <div class="input-group mb-2">
                <span class="input-group-text">As of:</span>
                <input type="text" name="report_date" class="form-control" 
                      value="{{ request()->report_date ?? date('M j, Y') }}" />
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
{{-- <script>
  $(document).ready(function () {
    function getMaxSpanDays(period) {
        switch (period) {
            case 'Daily':
            case 'Weekly':
                return 730;
            case 'Monthly':
            case 'Quarterly':
                return 5 * 365; // 5 years
            case 'Annually':
                return 10 * 365 + 3; // 10 years (including leap years)
            default:
                return 730; // Default to 2 years
        }
    }

    // Date Range initialization
    var periodRange = '{{ request()->period_range }}';
    var startDate = periodRange ? moment(periodRange.split(' - ')[0]) : moment().subtract(6, 'day');
    var endDate = periodRange ? moment(periodRange.split(' - ')[1]) : moment();
    var selectedPeriod = $("#select-period").val();
    
    $('input[name="period_range"]').daterangepicker({
        startDate: startDate,
        endDate: endDate,
        maxSpan: {
            "days": getMaxSpanDays(selectedPeriod)
        }
    });

    $("#select-period").on('change', function () {
        var newMaxSpan = getMaxSpanDays($(this).val());

        $('input[name="period_range"]').daterangepicker({
            startDate: startDate,
            endDate: endDate,
            maxSpan: {
                "days": newMaxSpan
            }
        });
    });
  });

</script> --}}
@include('_particles.print-doc-js', ['entity' => 'Rolling Cash Forecast'])

@endsection
