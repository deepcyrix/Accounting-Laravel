@extends('_layouts.deep')

@section('title', 'Budget Allocations')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      @can('create budgetallocations')
      <a href="{{ route('deep.budget-allocations.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Budget Allocation
      </a>
      @endcan
      @canany(['delete budgetallocations','restore budgetallocations','permanent-delete budgetallocations'])
      <a id="archive-btn" href="{{ route('deep.budget-allocations.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @endcanany
      @canany(['batch-delete budgetallocations','export budgetallocations'])
      @include('_partials.drop-actions', ['xlxs' => route('deep.reports.budget-xlsx')])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
      </a>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  @widget('budget_allocation_widget')
  <div id="tag_container">
    @include('deep.outflows.budget-allocations.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.batch-delete-modal', ['url' => route('deep.budget-allocations.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Budget Allocation'])
@endsection

@section('offcanvas')
@include('components.modal.index-filter')
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')
@include('_partials.calendar-js')
@endsection
