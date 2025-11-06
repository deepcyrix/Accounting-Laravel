@extends('_layouts.portal')

@section('title', 'Journal Entries')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@include('_partials.tables.styles.header-dark')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.solarform-style')
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    
    <!-- Document Header -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <h3 class="card-title mb-1">Document: Payment Request #PR-0001</h3>
          <small class="text-muted">Created on November 3, 2025 • Project: Main Building Construction</small>
        </div>
        <div>
          <a href="#" class="btn btn-outline-primary">
            <i class="ti ti-arrow-left me-1"></i>Back to Document
          </a>
        </div>
      </div>
    </div>

    <!-- Journal Entries List -->
    <div class="card border-0 shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="ti ti-list-details me-1"></i> Journal Entries Linked to this Document</h4>
        <div class="d-flex align-items-center">
          <span class="badge bg-success me-3 fs-6">Total: ₱850,000</span>
          <a href="#" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> Create New Journal Entry
          </a>
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
              <tr>
                <th class="dtheader">#</th>
                <th class="dtheader">Date</th>
                <th class="dtheader">Journal Code</th>
                <th class="dtheader">Description</th>
                <th class="dtheader">Total Amount</th>
                <th class="dtheader text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>2025-11-03</td>
                <td>
                  <a href="#">
                    JE251027KB9L200001
                  </a>
                </td>
                <td>Accounts Receivable – Client</td>
                <td>500,000.00</td>
                <td class="text-center">
                  <a href="#" class="btn btn-sm btn-outline-primary"><i class="ti ti-eye"></i></a>
                  <a href="#" class="btn btn-sm btn-outline-warning"><i class="ti ti-edit"></i></a>
                  <a href="#" class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></a>
                </td>
              </tr>
              <tr>
                <td>2</td>
                <td>2025-11-03</td>
                <td>
                  <a href="#">
                    JE251027U89L600002
                  </a>
                </td>
                <td>Construction Expense</td>
                <td>300,000.00</td>
                <td class="text-center">
                  <a href="#" class="btn btn-sm btn-outline-primary"><i class="ti ti-eye"></i></a>
                  <a href="#" class="btn btn-sm btn-outline-warning"><i class="ti ti-edit"></i></a>
                  <a href="#" class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></a>
                </td>
              </tr>
              <tr>
                <td>3</td>
                <td>2025-11-03</td>
                <td>
                  <a href="#">
                    JE251027EYJY500003
                  </a>
                </td>
                <td>Owner’s Capital</td>
                <td>50,000.00</td>
                <td class="text-center">
                  <a href="#" class="btn btn-sm btn-outline-primary"><i class="ti ti-eye"></i></a>
                  <a href="#" class="btn btn-sm btn-outline-warning"><i class="ti ti-edit"></i></a>
                  <a href="#" class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
@endsection
