@extends('_layouts.deep')

@section('title', 'Budget Allocations')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @can('create budget-allocations')
      {{-- <a href="{{ route('deep.budget-allocations.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New
      </a> --}}
      @include('_particles.ba-multi-new', ['side' => 'deep'])
      @endcan
      @canany(['batch-delete budget-allocations','export budget-allocations'])
      @include('_partials.drop-actions', ['xlxs' => '#entity-export'])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      @canany(['delete budget-allocations','restore budget-allocations','permanent-delete budget-allocations'])
      <a id="archive-btn" href="{{ route('deep.budget-allocations.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
      @endcanany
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
@include('_partials.modals.batch-delete', ['url' => route('deep.budget-allocations.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Budget Allocation'])
@include('_partials.modals.export', ['url' => route(userside(). '.budget-allocations.export')])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
      <form action="{{ route('deep.budget-allocations.index') }}" method="GET">
      @csrf
        <div class="form-floating mb-3">
          <input type="text" name="daterange" class="form-control daterange" id="floating-input" autocomplete="off">
          <label for="floating-input">Date</label>
        </div>
        <div class="mt-3">
          <button class="btn" type="reset" data-bs-dismiss="offcanvas">
              Dismiss
          </button>
          <button class="btn" type="reset">
              Reset
          </button>
          <button class="btn btn-primary" type="submit" data-bs-dismiss="offcanvas">
              Generate
          </button>
        </div>
      </form>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@include('_partials.amount-masking-repeater-js')
@include('_partials.amount-masking-js')
@endsection

@section('page-scripts')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.calendar-js')
@include('_partials.amount-masking-repeater-js')
@include('_partials.amount-masking-js')

@endsection
