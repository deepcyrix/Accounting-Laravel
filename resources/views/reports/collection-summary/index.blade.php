@extends('_layouts.'.userside())

@section('title', $organization->name. ' Collection Summary Report')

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
  <div class="dropdown ps-2">
    <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
      <i class="ti ti-file-export me-2 icon"></i> Export
    </button>
    <div class="dropdown-menu dropdown-menu-end">
      <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
        <i class="ti ti-file-type-xls icon me-2"></i> Excel
      </a>
      <a class="dropdown-item" href="{{ route('portal.collection-summaries.generatePdf', array_merge(request()->all(), ['category' => $type])) }}" target="_blank">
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
    <div>
      @include('reports.collection-summary._partials.tabmenu')
    </div>
  </div>
</div>
@endsection

@section('modals')
  @include('_partials.modals.export', ['url' => route(userside(). '.collection-summaries.export',array_merge(request()->all()))])
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
@endsection

@section('page-scripts')
{{-- <script>
  // Date Range initialization
  var periodRange = '{{ request()->period_range }}';
  var startDate = periodRange ? moment(periodRange.split(' - ')[0]) :  moment().subtract(6, 'day');
  var endDate = periodRange ? moment(periodRange.split(' - ')[1]) : moment();

  $('input[name="period_range"]').daterangepicker({
    startDate: startDate,
    endDate: endDate,
    maxSpan: {
        "days": 730
    },
  });
</script> --}}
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
            console.log(end, start, end.diff(start, 'days'));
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

</script>
@endsection
