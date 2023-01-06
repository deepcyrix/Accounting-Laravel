@extends('_layouts.portal')

@section('title', 'Petty Cash Vouchers')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      <a href="{{ route('portal.petty-cash-vouchers.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Petty Cash Voucher
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('portal.outflows.petty-cash-vouchers.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.search-form')
@include('_partials.batch-delete-modal', ['url' => route('portal.petty-cash-vouchers.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Petty Cash Voucher'])
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')
@endsection
