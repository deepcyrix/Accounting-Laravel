@extends('_layouts.portal')

@section('title', 'General Ledger - Account Profile')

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
    .account-header {
      margin-bottom: 1rem;
    }
    .badge-account-type {
      font-size: .8rem;
      text-transform: uppercase;
    }
    .balance-summary {
      background: #f8f9fa;
      border-radius: .5rem;
      padding: 1rem;
    }
    .balance-summary h4 {
      margin: 0;
    }
  </style>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-lg-12 mb-3">

      <!-- Account Header -->
      <div class="card mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h3 class="fw-bold mb-0">Cash in Bank – BDO San Lazaro (001570691728)</h3>
              <div class="text-muted small">
                <span class="badge bg-primary badge-account-type me-2">Asset</span>
                <span>Account Code: 1100-00001</span><br>
                <span>Account Type: Cash and Cash Equivalents</span>
              </div>
            </div>
            {{-- <div>
              <button class="btn btn-outline-secondary btn-sm me-1">
                <i class="ti ti-arrow-left"></i> Back to Chart of Accounts
              </button>
              <button class="btn btn-primary btn-sm">
                <i class="ti ti-file-export"></i> Export Ledger
              </button>
            </div> --}}
          </div>
        </div>
      </div>

      <!-- Period Summary -->
      <div class="balance-summary mb-3">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h4 class="mb-1">Period: August 2025</h4>
            <div class="text-muted small">Beginning Balance: ₱9,487,849.32</div>
          </div>
          <div class="text-end">
            <div><strong>Ending Balance:</strong> <span class="text-success">₱3,605,242.45</span></div>
            <div class="small text-muted">As of August 31, 2025</div>
          </div>
        </div>
      </div>

      <!-- Ledger Entries Table -->
      <div class="card">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="thead-dark text-center">
              <tr>
                <th style="width: 80px;">Date</th>
                <th>Journal Source</th>
                <th>Reference</th>
                <th>Description</th>
                <th class="text-end">Debit</th>
                <th class="text-end">Credit</th>
                <th class="text-end">Running Balance</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">Aug 01</td>
                <td>Beginning Balance</td>
                <td>—</td>
                <td>Opening Balance</td>
                <td class="text-end">9,487,849.32</td>
                <td class="text-end">—</td>
                <td class="text-end fw-bold">9,487,849.32</td>
              </tr>
              <tr>
                <td class="text-center">Aug 05</td>
                <td>Cash Disbursement Journal</td>
                <td>CDJ-00012</td>
                <td>Payment to Supplier A</td>
                <td class="text-end">—</td>
                <td class="text-end">3,000,000.00</td>
                <td class="text-end">6,487,849.32</td>
              </tr>
              <tr>
                <td class="text-center">Aug 08</td>
                <td>Cash Receipts Journal</td>
                <td>CRJ-00021</td>
                <td>Collection from Client B</td>
                <td class="text-end">1,200,000.00</td>
                <td class="text-end">—</td>
                <td class="text-end">7,687,849.32</td>
              </tr>
              <tr>
                <td class="text-center">Aug 20</td>
                <td>General Journal</td>
                <td>GJ-00034</td>
                <td>Bank Service Charges</td>
                <td class="text-end">—</td>
                <td class="text-end">2,000.00</td>
                <td class="text-end">7,685,849.32</td>
              </tr>
              <tr class="table-light fw-bold">
                <td colspan="4" class="text-end">Totals</td>
                <td class="text-end">₱1,200,000.00</td>
                <td class="text-end">₱3,002,000.00</td>
                <td class="text-end text-success">₱7,685,849.32</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Notes -->
      <div class="alert alert-info small mt-3">
        <i class="ti ti-info-circle"></i>
        This General Ledger shows all journal entries posted to this account for the selected period, including beginning balance, receipts, disbursements, and adjustments.
      </div>

    </div>
  </div>
</div>
@endsection
