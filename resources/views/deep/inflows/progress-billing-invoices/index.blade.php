@extends('_layouts.deep')

@section('title', 'Progress Billing Invoices')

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
      @can('create invoices')
      <a href="{{ route('deep.progress-billing-invoices.create') }}" id="create-btn" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New
      </a>
      @endcan
      @canany(['batch-delete invoices','export invoices'])
      @include('_partials.drop-actions', [
        'xlxs' => '#entity-export'
      ])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      @canany(['delete invoices','restore invoices','permanent-delete invoices'])
      <a id="archive-btn" href="{{ route('deep.progress-billing-invoices.archives') }}" class="btn btn-outline-primary">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
      @endcanany
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  @widget('progress_billing_invoice')
  @if(request()->has('daterange') || request()->has('status'))
  <div class="alert alert-important bg-info-lt alert-dismissible" role="alert" id="alert">
    <div class="d-flex">
    <div class="me-1">
        <i class="ti ti-alert-circle icon"></i>
        Active Filter: <br>
        Daterange: {{ request()->daterange }} <br>
        Status: {{ request()->status }}
    </div>
    <div id="error-msg">
    </div>
    </div>
    <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
  </div>
  @endif
  <div id="tag_container">
    @include('deep.inflows.progress-billing-invoices.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('deep.progress-billing-invoices.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Progress Billing Invoice'])
@include('_partials.modals.export', ['url' => route(userside(). '.progress-billing-invoices.export')])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    @include('components.side-filter', ['route' => route('deep.progress-billing-invoices.index'), 'listedStatus' => $listedStatus])
  </div>
</div>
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
