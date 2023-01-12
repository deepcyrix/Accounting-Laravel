@extends('_layouts.portal')

@section('title', 'Cash Flow Categories')

@section('vendor-styles')
{{-- <link rel="stylesheet" href="{{ asset ('doi/css/vendors/yy-tree.css') }}"> --}}
<link rel="stylesheet" href="{{ asset ('doi/js/vendors/jstree/jstree.css') }}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" href="{{ asset('doi/prime/css/cashflow-categories.css') }}">
@endsection

@section('content')
  <div class="container-fluid">
    <div class="cash-pos-tabs mb-3">
      <ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
        <li class="nav-item ">
          <a href="#tab-inflow-categ" class="nav-link nav-link-title active" data-bs-toggle="tab">
            Cash Inflow
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-outflow-categ" class="nav-link nav-link-title" data-bs-toggle="tab">
            Cash Outflow
          </a>
        </li>
      </ul>

      <div class="tab-content mt-3">
        <div class="tab-pane active show" id="tab-inflow-categ">
          @include('portal.settings.cashflow.categ-inflow')
        </div>
        <div class="tab-pane" id="tab-per-bank">
          @include('portal.settings.cashflow.categ-outflow')
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="{{ asset('doi/js/vendors/jstree/jstree.js') }}"></script>
@endsection

@section('page-scripts')
{{--   <script src="{{ asset('doi/js/scripts/interface/plugins/extended-ui-treeview.js') }}"></script> --}}
  <script src="{{ asset('doi/js/scripts/interface/plugins/cashflow-categories.js') }}"></script>
@endsection