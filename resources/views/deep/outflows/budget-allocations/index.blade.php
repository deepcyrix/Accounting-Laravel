@extends('_layouts.deep')

@section('title', 'Budget Allocations')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      <a href="{{ route('deep.budget-allocations.create') }}" class="btn btn-primary">
        <i class="ti ti-plus icon"></i>
        New Budget Allocation
      </a>
      <a href="{{ route('deep.budget-allocations.archives') }}" class="btn btn-outline-primary store-record">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @include('_partials.drop-actions', ['xlxs' => route('deep.reports.calf-xlsx')])
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  @widget('ba_widget')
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
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')
@endsection
