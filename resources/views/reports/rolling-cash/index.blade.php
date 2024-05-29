@extends('_layouts.portal')

@section('title', 'Rolling Cashflow Forecast')

@section('vendor-styles')
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endsection

@section('page-styles')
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
  /*[section="cashpos"], #bank-view {
    display: none;
  }*/
	</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
  	<form>
  		<div id="rcff-report" class="btn-list">
	      {{-- <div class="input-group mb-2">
	        <span class="input-group-text">
	          <span class="subheader">Period:</span>
	        </span>
	        <select id="select-period" name="rcf_type" class="form-select">
	        	@php
					    $options = [
					        ['value' => '', 'label' => 'Daily'],
					        ['value' => 'weekly', 'label' => 'Weekly'],
					        ['value' => 'monthly', 'label' => 'Monthly'],
					        ['value' => 'quarterly', 'label' => 'Quarterly'],
					        ['value' => 'yearly', 'label' => 'Yearly'],
					    ];
						@endphp
						@foreach ($options as $option)
					    <option value="{{ $option['value'] }}" {{ request()->rcf_type == $option['value'] ? 'selected' : '' }}>
					      {{ $option['label'] }}
					    </option>
						@endforeach
			</select>
	      </div> --}}
	      {{-- <div class="input-icon">
			<span class="input-icon-addon">
				<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><line x1="11" y1="15" x2="12" y2="15" /><line x1="12" y1="15" x2="12" y2="18" /></svg>
			</span>
			<input id="report-date" type="text" name="reportDate" class="form-control pull-right" value="{{ request()->reportDate?? date('M d, Y') }}" />
		  </div>
	      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
	      	<i class="ti ti-report icon"></i> Generate
		  </button> --}}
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
      @include('reports.rolling-cash._partials.tabmenu')
    </div>
  </div>
</div>

@endsection

@section('vendor-scripts')
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  // Select2 initializations
  $('.sel-view').select2();
  $('.sel-project').select2();

  $('#form-perspective').on('change', function() {
    if ($(this).val() === 'p1') {
      $('#form-bank-options').prop('disabled', true);
    } else {
      $('#form-bank-options').prop('disabled', false);
    }
  });
</script>
{{-- <script>
	$('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });
</script> --}}
<script>
  // Date Range initialization
  var periodRange = '{{ request()->period_range }}';
  var startDate = periodRange ? moment(periodRange.split(' - ')[0]) :  moment().subtract(6, 'day');
  var endDate = periodRange ? moment(periodRange.split(' - ')[1]) : moment();

  $('input[name="period_range"]').daterangepicker({
    startDate: startDate,
    endDate: endDate
  });
  $('input[name="report_date"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    minYear: 1901,
    maxYear: parseInt(moment().format('YYYY'),10)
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

    XLSX.writeFile(wb, 'quick_export_rolling_cash.xlsx');
  }
  </script>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const perspectiveSelect = $('select[name="perspective"]').select2();
    const bankViewSection = $('#bank-view');

    const toggleBankView = () => {
      if (perspectiveSelect.val() === 'p3') {
        bankViewSection.show();
      } else {
        bankViewSection.hide();
      }
    };

    // Initial check
    toggleBankView();

    perspectiveSelect.on('change', toggleBankView);
  });
</script>
@endsection
