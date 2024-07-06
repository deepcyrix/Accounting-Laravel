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
  .form-select-sm {
    height: calc(1.4285714286em + 0.25rem + 2px);
    border-radius: 5px;
  }
  .form-control-sm { border-radius: 5px !important; }
	</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
  	<form>
  		<div id="rcff-report" class="btn-list">
			<button type="button" onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
				<i class="ti ti-file-analytics icon"></i> Export
			</button>
      {{-- @if($type == 'conso')
        <button type="button" id="doc-printer-view-btn" class="btn btn-primary"><i class="ti ti-printer icon"></i><span>Print View</span></button>
        <button type="button" id="doc-table-view-btn" class="btn btn-primary d-none"><i class="ti ti-table icon"></i><span>Table View</span></button>
        <button type="button" id="doc-printer-btn" class="btn btn-primary d-none"><i class="ti ti-printer icon"></i><span>Print</span></button>
      @endif --}}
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
    if ($(this).val() === 'p3') {
      $('#form-bank-options').prop('disabled', false);
      $('#select-view_bank-view').removeClass('d-none');
    } else {
      $('#form-bank-options').prop('disabled', true);
      $('#select-view_bank-view').addClass('d-none');
    }
  });
</script>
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

  var forecastRange = '{{ request()->forecast_range }}';
  var startDatex = forecastRange ? moment(forecastRange.split(' - ')[0]) :  moment();
  var endDatex = forecastRange ? moment(forecastRange.split(' - ')[1]) : moment().add(6, 'days');
  $('input[name="forecast_range"]').daterangepicker({
    startDate: startDatex,
    endDate: endDatex,
    ranges: {
      'Today': [moment(), moment()],
      'Tomorrow': [moment().add(1, 'days'), moment().add(1, 'days')],
      'Next 7 Days': [moment(), moment().add(6, 'days')],
      'Next 30 Days': [moment(), moment().add(29, 'days')],
      'This Month': [moment().startOf('month'), moment().endOf('month')],
      'Next Month': [moment().add(1, 'month').startOf('month'), moment().add(1, 'month').endOf('month')]
      }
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
