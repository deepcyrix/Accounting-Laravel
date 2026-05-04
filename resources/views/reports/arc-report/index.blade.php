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
  @php
    $hasFilters = collect([
        request()->has('search'),
        request()->filled('reportDate'),
        request()->filled('project_status'),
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

@push('report-filters')

  @livewire('components.search-input', [
    'placeholder' => 'Search...',
    'name' => 'search',
    'table_type' => 'normal'
  ])

  {{-- @livewire('components.as-of-date-input', [
    'title' => 'As Of Date filter',
    'name' => 'report_date',
    'label_name' => 'As Of Date',
    'value' => request('report_date', now()->format('Y-m-d')),
    'table_type' => 'normal'
  ]) --}}

  @livewire('reports.filter-components.as-of-date-input', [
    'name' => 'report_date'
  ])

  @livewire('components.status-select', [
    'label_name' => 'Project Status',
    'name' => 'project_status',
    'options' => [
        '' => 'All Status',
        'ongoing' => 'Ongoing',
        'completed' => 'Completed',
    ],
    'selected' => request()->get('project_status') ?? 'all',
    'table_type' => 'normal'
  ])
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
@endsection

@section('page-scripts')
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
