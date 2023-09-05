@extends('_layouts.portal')

@section('title', $organization->name. ' Document Settings')

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="btn-list">
    @can('create salesorders')
    <a id="create-btn" href="{{ route('portal.sales-orders.create') }}" class="btn btn-primary store-record">
      <i class="ti ti-download icon"></i>
      Export Data
    </a>
    @endcan
    @canany(['batch-delete salesorders','export salesorders'])
    @include('_partials.drop-actions', ['xlxs' => route('portal.reports.sales-xlsx'), 'import' => route('portal.sales-orders.import')])
    @endcanany
    <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
    </a>
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="mb-4">
            <h2 class="mt-1">Data Management</h2>
            <p>Here you can manage your export history..</p>
          </div>
          <div class="px-3">
            @include('portal.organization.data-exports.table')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@endsection
