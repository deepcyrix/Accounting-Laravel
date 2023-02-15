@extends('_layouts.deep')

@section('title', 'Cash Advances')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
  {{-- <style>
    .table {
        overflow: auto;
    }
/*    .table th:first-child,*/
    .table th:nth-child(2),
/*    .table td:first-child,*/
    .table td:nth-child(2) {
        position: sticky;
        left: 0;
        background-color: #fff;
    }
  </style> --}}
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      <a href="{{ route('deep.cash-advances.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>New
      </a>
      <div class="dropdown">
        <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-layout-grid-add icon"></i>More
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <a class="dropdown-item" href="{{ route('deep.liquidations.index') }}">
            <i class="ti ti-list-details me-1"></i> Liquidations
          </a>
          <a class="dropdown-item" data-bs-target="#batch-approve" data-bs-toggle="modal">
            <i class="ti ti-fingerprint me-1"></i> Archives
          </a>
        </div>
      </div>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  @widget('ca_widget')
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
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script></script>
@endsection

@section('page-scripts')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')
@endsection
