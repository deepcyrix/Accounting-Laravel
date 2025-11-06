@extends('_layouts.portal')

@section('title', 'Nested Tree Structure')

@section('vendor-styles')
@include('_partials.tables.styles.header-dark')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/outflows.css') }}">
@include('_partials.solarform-style')
<style>
  .table td, .table th {
    vertical-align: middle;
  }
  .summary-label {
    font-weight: 600;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">

  <div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Chart of Accounts</h3>
      <a href="#" class="btn btn-primary btn-sm">Add Account</a>
    </div>
    <div class="card-body">
      <x-nested-tree :nodes="$chartOfAccounts" />
    </div>
  </div>

</div>
@endsection
