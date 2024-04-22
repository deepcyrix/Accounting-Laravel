@extends('_layouts.deep')

@section('title', 'Acknowledgement Receipts')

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
      @can('create acknowledgment-receipts')
      <a href="{{ route('deep.acknowledgement-receipts.create') }}" id="create-btn" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New
      </a>
      @endcan
      @canany(['batch-delete acknowledgment-receipts','export acknowledgment-receipts'])
      @include('_partials.drop-actions', [
        'xlxs' => '#entity-export'
      ])
      @endcanany
      @include('_partials.filter-anchor')
      @canany(['delete acknowledgment-receipts','restore acknowledgment-receipts','permanent-delete acknowledgment-receipts'])
      <a href="{{ route('deep.acknowledgement-receipts.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
      @endcanany
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  @widget('acknowledgement_receipt')
  <div id="tag_container">
    @include('deep.inflows.acknowledgement-receipts.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('deep.acknowledgement-receipts.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Acknowledgement Receipts'])
@include('_partials.modals.export', ['url' => route(userside(). '.acknowledgement-receipts.export')])
@endsection

@section('offcanvas')
@include('_partials.filter-offcanvas')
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
@endsection
