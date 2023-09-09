@extends('_layouts.portal')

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
      @can('create acknowledgmentreceipts')
      <a href="{{ route('portal.acknowledgement-receipts.create') }}" id="create-btn" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Receipt
      </a>
      @endcan
      @canany(['delete acknowledgmentreceipts','restore acknowledgmentreceipts','permanent-delete acknowledgmentreceipts'])
      <a href="{{ route('portal.acknowledgement-receipts.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @endcanany
      @canany(['batch-delete acknowledgmentreceipts','export acknowledgmentreceipts'])
      @include('_partials.drop-actions', [
        'xlxs' => route('portal.reports.receipts-xlsx')
      ])
      @endcanany
      @include('_partials.filter-anchor')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  @widget('acknowledgement_receipt')
  <div id="tag_container">
    @include('portal.inflows.acknowledgement-receipts.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.acknowledgement-receipts.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Acknowledgement Receipts'])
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
