@extends('_layouts.'.userside())

@section('title', 'Bank Recons')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @canAny(['delete bank-transactions'])
        @include('_partials.drop-actions', [
        ])
      @endcan
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
  @include('_partials.error-alert')
  @include('_partials.warning-alert')
  @include('_partials.danger-alert')
  @include('_partials.info-alert')
</div>
  @include('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Status',      'paramName' => 'status'],
  ]])
  {{-- <div id="tag_container">
    @include('banking.accounts.table')
  </div> --}}
  <div class="tab-content">
    @include('banking.recons.table')
  </div>
</div>
@endsection

@section('offcanvas')
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route(userside() . '.bank-recons.batchDelete')])
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.amount-masking-js')
@endsection
