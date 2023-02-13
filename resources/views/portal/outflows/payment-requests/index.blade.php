@extends('_layouts.portal')

@section('title', 'Payment Requests')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      <a href="{{ route('portal.payment-requests.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Payment Request
      </a>
      <a href="{{ route('portal.payment-requests.archives') }}" class="btn btn-outline-primary">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('portal.outflows.payment-requests.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.search-form')
@include('_partials.batch-delete-modal', ['url' => route('portal.payment-requests.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Payment Request'])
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
