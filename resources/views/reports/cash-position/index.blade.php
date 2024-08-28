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
	</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
  	<form>
  		<div id="rcff-report" class="btn-list">
        <a data-bs-toggle="modal" href="#modal-confirm-beb" role="button"
        href="#" class="btn btn-outline-info">
        <i class="ti ti-refresh-alert icon" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Fetch latest bank balances.."></i>
          Sync
        </a>
        <button type="button" onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
          <i class="ti ti-file-analytics icon"></i> Export
        </button>
			{{-- <button type="button" id="doc-printer-view-btn" class="btn btn-primary"><i class="ti ti-printer icon"></i><span>Print View</span></button>
			<button type="button" id="doc-table-view-btn" class="btn btn-primary d-none"><i class="ti ti-table icon"></i><span>Table View</span></button>
			<button type="button" id="doc-printer-btn" class="btn btn-primary d-none"><i class="ti ti-printer icon"></i><span>Print</span></button> --}}
		</div>
  	</form>
  </div>
@endsection

@section('modals')
<div class="modal modal-blur fade" id="modal-confirm-beb" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-success"></div>
      <div class="modal-body text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-green icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><path d="M9 12l2 2l4 -4" /></svg>
        <h3>Are you sure you want to sync date balances?</h3>
        <div class="text-muted">Proceeding will generate bank balance entries for all accounts up to the most recent day.</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <form id="modal-confirm-form" class="needs-validation" novalidate action="{{ route(userside(). '.cash-positions.sync') }}" method="POST">
            @csrf
            <div class="row">
              <div class="col-auto">
                <a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a>
             </div>
              <div class="col">
                <button type="submit" id="modal-confirm-btn" class="btn btn-success w-100">
                Yes, create entries
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="cash-pos-tabs">
      <ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
        <li class="nav-item">
          <a href="{{ route('portal.cash-positions.index') }}" id="tab-summary-id" class="nav-link nav-link-title {{ $type == 'summary'? 'active':'' }}">
            Cash Position Summary
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('portal.cash-positions.perbank') }}" id="tab-per-bank-id" class="nav-link nav-link-title {{ $type == 'perbank'? 'active':'' }}">
            Per Bank
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('portal.cash-positions.allbanks') }}" id="tab-allbanks-id" class="nav-link nav-link-title {{ $type == 'allbanks'? 'active':'' }}">
            Consolidated
          </a>
        </li>
      </ul>
      
      <div class="tab-content">
        <div class="tab-pane {{ $type == 'summary'? 'active show':'' }}" id="tab-conso">
          @if($type == 'summary')
            @include('reports.cash-position.summary')
          @endif
        </div>
        <div class="tab-pane {{ $type == 'allbanks'? 'active show':'' }}" id="tab-per-proj">
          @if($type == 'allbanks')
          @include('reports.cash-position.allbanks')
          @endif
        </div>
        <div class="tab-pane {{ $type == 'perbank'? 'active show':'' }}" id="tab-all-proj">
          @if($type == 'perbank')
          @include('reports.cash-position.perbank')
          @endif
        </div>
      </div>
      
    </div>
  </div>
</div>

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
