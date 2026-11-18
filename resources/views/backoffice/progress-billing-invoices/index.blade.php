@extends('_layouts.portal')

@section('title', 'Progress Billing Invoices')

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
    ['display' => 'Search', 'paramName' => 'search'],
  ]])

  <div id="tag_container">
    @include('backoffice.progress-billing-invoices.table')
  </div>
</div>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@endsection
