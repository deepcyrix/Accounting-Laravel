@extends('_layouts.portal')

@section('title', 'Trial Balance Report')

@section('vendor-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('page-styles')
  <link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/buttons.css') }}">
  <link rel="stylesheet" href="{{ asset('doi/css/styles/pages/doc-headers.css') }}">
  @include('_partials.solarform-style')
  <style>
    .table td, .table th {
      vertical-align: middle;
    }
    .report-header {
      margin-bottom: 1rem;
    }
    .report-summary {
      font-size: .9rem;
      color: #6c757d;
    }
    .balance-check {
      font-weight: 600;
    }
    .balance-ok {
      color: #28a745;
    }
    .balance-not {
      color: #dc3545;
    }
  </style>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-md-12 col-lg-12 mb-3">

      <!-- Report Header -->
      <div class="card mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center report-header">
            <div>
              <h3 class="mb-0 fw-bold">Trial Balance Report</h3>
              <div class="report-summary">
                <span>ABC Construction Corporation</span><br>
                <span>As of: December 31, 2025</span>
              </div>
            </div>
            {{-- <div>
              <button class="btn btn-primary btn-sm">
                <i class="ti ti-file-export"></i> Export
              </button>
              <button class="btn btn-secondary btn-sm">
                <i class="ti ti-printer"></i> Print
              </button>
            </div> --}}
          </div>
        </div>
      </div>

      <!-- Trial Balance Table -->
      <div class="card">
        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead class="thead-dark text-center">
              <tr>
                <th class="dtheader" style="width: 60px;">#</th>
                <th class="dtheader">Account Code</th>
                <th class="dtheader">Account Title</th>
                <th class="dtheader text-end">Debit</th>
                <th class="dtheader text-end">Credit</th>
                <th class="dtheader text-center">Balance</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">1</td>
                <td>1000</td>
                <td>Cash on Hand</td>
                
                <td class="text-end">150,000.00</td>
                <td class="text-end"></td>
                <td class="text-center balance-check balance-ok">
                  {{-- <i class="ti ti-circle-check"></i> --}}
                </td>
              </tr>
              <tr>
                <td class="text-center">2</td>
                <td>1100</td>
                <td>Accounts Receivable</td>
                
                <td class="text-end">80,000.00</td>
                <td class="text-end"></td>
                <td class="text-center balance-check balance-ok">
                  {{-- <i class="ti ti-circle-check"></i> --}}
                </td>
              </tr>
              <tr>
                <td class="text-center">3</td>
                <td>2000</td>
                <td>Accounts Payable</td>
                
                <td class="text-end"></td>
                <td class="text-end">90,000.00</td>
                <td class="text-center balance-check balance-ok">
                  {{-- <i class="ti ti-circle-check"></i> --}}
                </td>
              </tr>
              <tr>
                <td class="text-center">4</td>
                <td>3000</td>
                <td>Owner’s Equity</td>
                
                <td class="text-end"></td>
                <td class="text-end">140,000.00</td>
                <td class="text-center balance-check balance-ok">
                  {{-- <i class="ti ti-circle-check"></i> --}}
                </td>
              </tr>
              <tr class="table-light fw-bold">
                <td colspan="3" class="text-end">Total</td>
                
                <td class="text-end">230,000.00</td>
                <td class="text-end">230,000.00</td>
                <td class="text-center balance-check balance-ok">
                  <i class="ti ti-circle-check"></i> Balanced
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Notes -->
      <div class="mt-3">
        <div class="alert alert-info small">
          <i class="ti ti-info-circle"></i>
          The trial balance is used to verify that the total debit balances equal the total credit balances. 
          Each account line shows whether it is balanced under double-entry accounting principles.
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
