@extends('_layouts.deep')

@section('title', 'Cash Vouchers')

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
      @can('create cashvouchers')
      <a href="{{ route('deep.cash-vouchers.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Cash Voucher
      </a>
      @endcan
      @canany(['delete cashvouchers','restore cashvouchers','permanent-delete cashvouchers'])
      <a href="{{ route('deep.cash-vouchers.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @endcanany
      @canany(['batch-delete cashvouchers','export cashvouchers'])
      @include('_partials.drop-actions', ['xlxs' => route('deep.reports.cv-xlsx')])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
      </a>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  @widget('cash_voucher')
  <div id="tag_container">
    @include('deep.outflows.cash-vouchers.table')
  </div>
</div>
@endsection

@section('modals')
{{-- @include('_partials.forms.search') --}}
@include('_partials.modals.batch-delete', ['url' => route('deep.cash-vouchers.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Cash Voucher'])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
      <form action="{{ route('deep.cash-vouchers.index') }}" method="GET">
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
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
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
