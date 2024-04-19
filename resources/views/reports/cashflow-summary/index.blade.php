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
  .sel-project {width: 300px}
  .range-date {width: 240px}
	</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
  	<form>
  		<div id="rcff-report" class="btn-list">
			<button type="button" onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
				<i class="ti ti-file-analytics icon"></i> Export
			</button>
			<button type="button" id="doc-printer-view-btn" class="btn btn-primary"><i class="ti ti-printer icon"></i><span>Print View</span></button>
			<button type="button" id="doc-table-view-btn" class="btn btn-primary d-none"><i class="ti ti-table icon"></i><span>Table View</span></button>
			<button type="button" id="doc-printer-btn" class="btn btn-primary d-none"><i class="ti ti-printer icon"></i><span>Print</span></button>
		</div>
  	</form>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="cash-pos-tabs">
      <ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
        <li class="nav-item">
          <a href="#tab-conso" id="tab-summary-id" {{-- onclick="tablerswitch('daily', 'summary')" --}} class="nav-link nav-link-title active" data-bs-toggle="tab">
            Consolidated
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-all-proj" id="tab-conso-id" onclick="tablerswitch('daily', 'consolidated')" class="nav-link nav-link-title" data-bs-toggle="tab">
            All Projects (As of Date)
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-per-proj" id="tab-per-bank-id" onclick="tablerswitch('daily', 'perbank')" class="nav-link nav-link-title" data-bs-toggle="tab">
            Per Project (Detailed)
          </a>
        </li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane active show" id="tab-conso">
          @include('reports.cashflow-summary.conso')
        </div>
        <div class="tab-pane" id="tab-all-proj">
          @include('reports.cashflow-summary.all-projects')
        </div>
        <div class="tab-pane" id="tab-per-proj">
          @include('reports.cashflow-summary.per-project')
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('vendor-scripts')
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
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
  $('input[name="dates"]').daterangepicker({ startDate: moment(), endDate: moment().add(7, 'day')});
  $('input[name="singular-date"]').daterangepicker({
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
{{-- <script>
  function exportToExcel() {
    const tables = document.querySelectorAll('table');
    const wb = XLSX.utils.book_new();

    tables.forEach((table, index) => {
      const ws = XLSX.utils.table_to_sheet(table);
      XLSX.utils.book_append_sheet(wb, ws, 'Table ' + (index + 1));
    });

    XLSX.writeFile(wb, 'quick_export_rolling_cash.xlsx');
  }
</script> --}}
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

    XLSX.writeFile(wb, 'quick_export_rolling_cash.xlsx');
  }
  </script>
@endsection
