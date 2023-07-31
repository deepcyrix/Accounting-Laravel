@extends('_layouts.deep')

@section('title', 'Petty Cash Vouchers')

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
      @can('create pettycashvouchers')
      <a href="{{ route('deep.petty-cash-vouchers.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Petty Cash Voucher
      </a>
      @endcan
      @canany(['delete pettycashvouchers','restore pettycashvouchers','permanent-delete pettycashvouchers'])
      <a href="{{ route('deep.petty-cash-vouchers.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @endcanany
      @canany(['batch-delete pettycashvouchers','export pettycashvouchers'])
      @include('_partials.drop-actions', ['xlxs' => route('deep.reports.pcv-xlsx')])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
      </a>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('deep.outflows.petty-cash-vouchers.table')
  </div>
</div>
@endsection

@section('offcanvas')
@include('components.modal.index-filter')
@endsection

@section('modals')
@include('_partials.batch-delete-modal', ['url' => route('deep.petty-cash-vouchers.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Petty Cash Voucher'])
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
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
