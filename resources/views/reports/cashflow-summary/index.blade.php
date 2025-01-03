@extends('_layouts.'.userside())

@section('title', "Cash Flow Summary")

@section('vendor-styles')
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
  <link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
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
	</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
  	{{-- <form>
  		<div id="rcff-report" class="btn-list">
			  <button type="button" onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
				  <i class="ti ti-file-analytics icon"></i> Export
			  </button>
		  </div>
  	</form> --}}
    <div class="dropdown ps-2">
      <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
        <i class="ti ti-file-export me-2 icon"></i> Export
      </button>
      <div class="dropdown-menu dropdown-menu-end">
        {{-- <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
          <i class="ti ti-file-type-xls icon me-2"></i> Excel
        </a> --}}
        <a type="button" onclick="exportToExcel()" class="dropdown-item" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
				  <i class="ti ti-file-analytics icon"></i> Export
			  </a>
        <a class="dropdown-item" href="{{ route('portal.cashflow.generatePdf', array_merge(request()->all(), ['type' => $type])) }}" target="_blank">
          <i class="ti ti-file-type-pdf icon me-2"></i> PDF
        </a>
      </div>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="cash-pos-tabs">
      @include('reports.cashflow-summary._partials.tabmenu')
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  {{-- <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script> --}}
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
  $('input[name="report_date"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    minYear: 1901,
    maxYear: parseInt(moment().format('YYYY'),10)
  });

</script>
<script>
	$('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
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
<script>
  function isParentHidden(element) {
    if (!element.parentElement) return false;
    if (element.parentElement.classList.contains('d-none')) return true;
    return isParentHidden(element.parentElement);
  }

  function exportToExcel() {
    const tables = document.querySelectorAll('table');
    const wb = XLSX.utils.book_new();
    let sheetIndex = 1;

    tables.forEach((table) => {
      if (!isParentHidden(table)) {
        const ws = XLSX.utils.table_to_sheet(table);
        XLSX.utils.book_append_sheet(wb, ws, 'Table ' + sheetIndex);
        sheetIndex++;
      }
    });

    XLSX.writeFile(wb, 'quick_export_cash_flow.xlsx');
  }
  </script>
@endsection
