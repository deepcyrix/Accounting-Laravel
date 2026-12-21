@extends('_layouts.'.userside())

@section('title', "Cash Position Report")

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
  .wrap-requestor {
    white-space: normal !important;
    word-break: break-word;
    min-width: 280px;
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
        <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
          <i class="ti ti-file-type-xls icon me-2"></i> Excel
        </a>
        <a class="dropdown-item" href="{{ route('portal.cash-positions.generatePdf', array_merge(request()->all(), ['type' => $type])) }}" target="_blank">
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
  <div class="row">
    @include('reports.cash-position._partials.tabmenu')
  </div>
</div>

@endsection

@section('modals')
  @include('_partials.modals.export', ['url' => route(userside(). '.cash-positions.export',array_merge(request()->all()))])
@endsection

@section('vendor-scripts')
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
  <script src="{{ asset('libs/litepicker/dist/litepicker.js') }}"></script>
  <script src="{{ asset ('doi/js/scripts/forms/form-elements.js')}}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  // Select2 initializations
  $('.sel-view').select2();
  $('.sel-project').select2();
</script>
<script>
  $('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });
</script>
<script>
  $(document).ready(function () {
    function getMaxSpanDays(period) {
      const start = moment().startOf('year'); // Ensure clean base date

      switch (period) {
        case 'Daily':
        case 'Weekly': {
            const end = moment(start).add(2, 'years').endOf('year');
            return end.diff(start, 'days');
        }
        case 'Monthly':
        case 'Quarterly': {
            const end = moment(start).add(5, 'years').endOf('year');
            return end.diff(start, 'days');
        }
        case 'Annually': {
            const end = moment(start).add(10, 'years').endOf('year');
            return end.diff(start, 'days');
        }
        default: {
            const end = moment(start).add(2, 'years').endOf('year');
            return end.diff(start, 'days');
        }
      }
  }

    // Date Range initialization
    var periodRange = '{{ request()->period_range }}';
    var startDate = periodRange ? moment(periodRange.split(' - ')[0]) : moment().startOf('year');
    var endDate = periodRange ? moment(periodRange.split(' - ')[1]) : moment().endOf('year');
    var selectedPeriod = $("#select-period").val() || 'Annually';
    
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

</script>
@include('_particles.print-doc-js', ['entity' => 'Rolling Cash Forecast'])

<script>
$("#doc-printer-view-btn").click(function(){
  $("#doc-printer-btn").removeClass("d-none")
  $("#rcff-reportt").removeClass("d-none")
  $("#doc-table-view-btn").removeClass("d-none")
  $("#doc-printer-view-btn").addClass("d-none")
  $("#rcff-report-table").addClass("d-none")
})
$("#doc-table-view-btn").click(function(){
  $("#doc-printer-btn").addClass("d-none")
  $("#rcff-reportt").addClass("d-none")
  $("#doc-table-view-btn").addClass("d-none")
  $("#doc-printer-view-btn").removeClass("d-none")
  $("#rcff-report-table").removeClass("d-none")
})
</script>
@endsection
