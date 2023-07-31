@extends('_layouts.deep')

@section('title', 'Cash Advances')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
  <style>
    .table {
        overflow: auto;
    }
    .table th:first-child,
    .table th:nth-child(2),
    .table td:first-child,
    .table td:nth-child(2) {
        position: sticky;
        left: 0;
        background-color: #fff;
    }
  </style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      @can('create cashadvances')
      @include('_particles.ca-multi-new', ['side' => 'deep'])
      @endcan
      @canany(['delete cashadvances','restore cashadvances','permanent-delete cashadvances'])
      <a id="archive-btn" href="{{ route('deep.cash-advances.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @endcanany
      @canany(['batch-delete cashadvances','export cashadvances'])
      @include('_partials.drop-actions', ['xlxs' => route('deep.reports.calf-xlsx')])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
      </a>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  {{-- @widget('ca_widget') --}}
  <div id="tag_container">
    @include('deep.outflows.cash-advances.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.batch-delete-modal', ['url' => route('deep.cash-advances.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Cash Advance'])
@endsection

@section('offcanvas')
@include('components.modal.index-filter')
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')
@include('_partials.calendar-js')
@endsection
