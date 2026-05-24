@extends('_layouts.portal')

@section('title', 'Job Orders')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
  <style>
    .alert-container .alert{
      width: 448px;
    }
  </style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @can('create job-orders')
      <a href="{{ route(userside(). '.job-orders.create') }}" id="create-btn" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New
      </a>
      @endcan
      @canany(['delete job-orders','export job-orders'])
      @include('_partials.drop-actions', ['xlxs' => '#entity-export', 'pdf_export' => '#modal-pdf-export',])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      @canany(['delete job-orders','restore job-orders','permanent-delete job-orders'])
      <a id="archive-btn" href="{{ route(userside(). '.job-orders.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
      @endcanany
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
  @widget('job_orders')
  @include('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Search', 'paramName' => 'search'],
    ['display' => 'Status',      'paramName' => 'status'],
    ['display' => 'Date Range',  'paramName' => 'daterange']
  ]])
  <div id="tag_container">
    @include('portal.inflows.job-orders.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route(userside(). '.job-orders.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Job Order'])
@include('_partials.modals.export', ['url' => route(userside(). '.job-orders.export', array_merge(request()->all()))])

@include('_partials.modals.export', [
  'url' => route(userside(). '.job-orders.exportZip', array_merge(request()->all())),
  'modal_id' => 'modal-pdf-export',
  'file_type' => 'PDF',
  'message' => 'Do you really want to export the selected entries as PDF?',
  'note_message' => 'This will generate a PDF for each selected job order and compile them into a zip file for download.',
  'has_selected_entries' => true,
])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    @include('components.side-filter', ['route' => route(userside(). '.job-orders.index', array_merge(request()->all())), 'listedStatus' => $listedStatus])
  </div>
</div>
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.calendar-js')
@include('_partials.copy-row-js')

<script type="text/javascript">
  $(".platformselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Platforms..",
    dropdownParent: $('#add-org')
  });
  $("#org-status").select2({
    placeholder: "Select Status",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#add-org')
  });
  $("#org-type").select2({
    placeholder: "Select Type",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#add-org')
  });
</script>


@endsection
