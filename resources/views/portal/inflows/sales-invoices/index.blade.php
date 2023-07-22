@extends('_layouts.portal')

@section('title', 'Sales Invoices')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
  <style>
    .icon-sm {
      font-size: 14px;
    }
  </style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      @can('create invoices')
      <a id="create-btn" href="{{ route('portal.sales-invoices.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Sales Invoice
      </a>
      @endcan
      @canany(['delete invoices','restore invoices','permanent-delete invoices'])
      <a id="archive-btn" href="{{ route('portal.sales-invoices.archives') }}" class="btn btn-outline-primary">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @endcanany
      @canany(['batch-delete invoices','export invoices'])
      @include('_partials.drop-actions', [
        'xlxs' => route('portal.reports.invoices-xlsx')
      ])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
      </a>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  @widget('sales_invoices')
  <div id="tag_container">
    @include('portal.inflows.sales-invoices.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.batch-delete-modal', ['url' => route('portal.sales-invoices.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Sales Invoice'])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
      <form action="{{ route('portal.sales-invoices.index') }}" method="GET">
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
