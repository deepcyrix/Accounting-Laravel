@extends('_layouts.'.userside())

@section('title', $organization->name. ' ARC Report')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/modals.css') }}">
@include('reports.aging-report.ar-layout')
<style>
.column-val-wrap {
  white-space: nowrap;
}
/*.desc-wrap {
  max-width: 500px !important;
  white-space: normal;
}*/
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
  <div>@include('_partials.forms.search')</div>
  <form action="{{ route('portal.arc-reports.index', array_merge(request()->all())) }}" class="d-flex d-inline">
    <div class="ps-2">
      <div class="input-icon">
        <span class="input-icon-addon">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><line x1="11" y1="15" x2="12" y2="15" /><line x1="12" y1="15" x2="12" y2="18" /></svg>
        </span>
        <input id="report-date" type="text" name="reportDate" class="form-control pull-right" value="{{ request()->reportDate?? date('M d, Y') }}" />
      </div>
    </div>
    <div class="ps-2">
      <div class="input-group">
        <span class="input-group-text">
          Project Status
        </span>
        <select class="form-control" name="project_status" id="">
          <option value="">All Status</option>
          <option value="ongoing" {{ request()->get('project_status') == 'ongoing' ? 'selected' : '' }}>
            Ongoing
          </option>
          <option value="completed" {{ request()->get('project_status') == 'completed' ? 'selected' : '' }}>
            Completed
          </option>
        </select>
      </div>
    </div>
    <div class="ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </form>
  {{-- <div class="ps-2">
    <a data-bs-toggle="modal" data-bs-target="#entity-export" class="btn btn-outline-primary mx-1">
      <i class="ti ti-database-export me-1"></i> Export
    </a>
  </div> --}}
  <div class="dropdown ps-2">
    <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
      <i class="ti ti-file-export me-2 icon"></i> Export
    </button>
    <div class="dropdown-menu dropdown-menu-end">
      <a class="dropdown-item cursor-pointer" data-bs-target="#entity-export" data-bs-toggle="modal">
        <i class="ti ti-file-type-xls icon me-2"></i> Excel
      </a>
      <a class="dropdown-item" href="{{ route('portal.arc-reports.generatePdf', request()->all()) }}" target="_blank">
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
  <h3 class="fw-normal mb-2">Detailed ARC Report</h3>
  <div id="tag_container">
    @include('reports.arc-report.table')
  </div>
</div>
@endsection

@section('modals')

  <div class="modal modal-right fade" id="modal-edit-arc" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit ARC</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="arc-form" method="POST">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Expected Date of Collection</label>
              <input type="date" class="form-control" name="expected_date" placeholder="Expected Date of Collection" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea class="form-control" name="remarks" rows="3" placeholder="Remarks"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @include('_partials.modals.export', ['url' => route(userside(). '.arc-reports.export',array_merge(request()->all()))])
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
@endsection

@section('page-scripts')
<script>
  $('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });
</script>
<script>
 // JavaScript/jQuery code
$(document).ready(function() {
  // Iterate through each header cell with class "column-val-wrap"
  $('.column-val-wrap').each(function() {
    // Get the maximum width of the content in the column
    var maxWidth = 0;

    // Iterate through each cell in the column
    $(this).parent().find('td').each(function() {
      var cellWidth = $(this).text().length * 10; // You can adjust the multiplier for better estimation
      if (cellWidth > maxWidth) {
        maxWidth = cellWidth;
      }
    });

    // Set the width of the current header cell to the maximum width
    $(this).width(maxWidth);
  });
});
</script>
<script type="text/javascript">
  $('#modal-edit-arc').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      expected_date = link.data('expected_date'),
      remarks = link.data('remarks'),
      modal = $(this);
    $('#arc-form').attr('action', url);
    if(expected_date != ''){
      $('input[name="expected_date"]').val(expected_date);
    }
    if(remarks != ''){
      $('textarea[name="remarks"]').val(remarks);
    }
  });
</script>
<script>
  function exportToExcel() {
    const tables = document.querySelectorAll('table');
    const wb = XLSX.utils.book_new();

    tables.forEach((table, index) => {
      const ws = XLSX.utils.table_to_sheet(table);
      XLSX.utils.book_append_sheet(wb, ws, 'Table ' + (index + 1));
    });

    XLSX.writeFile(wb, 'quick_export_arc_report.xlsx');
  }
</script>
@endsection
