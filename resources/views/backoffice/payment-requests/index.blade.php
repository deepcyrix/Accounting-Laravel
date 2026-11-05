@extends('_layouts.portal')

@section('title', 'Payment Requests')

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    @include('_partials.forms.search')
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
    @include('backoffice.payment-requests.table')
  </div>
</div>
@endsection
