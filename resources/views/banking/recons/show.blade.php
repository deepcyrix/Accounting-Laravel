@extends('_layouts.portal')

@section('title', 'Bank Recon Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<style type="text/css">
#ack-report-preview h1.doc-title {
  font-weight: 800;
}
#ack-code {
  font-size: 1.2em;
  font-weight: 500;
}
#ack-rep-body {
  padding: 0 4em;
}
#ack-footer {
  border-top: 2px dotted grey;
  color: grey;
}
.alert-container .alert{
      width: 100%;
    }
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9">

      <!-- Bank Recon Header -->
      <div class="card border-0 mb-3 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h2 class="mb-0">{{ $bankRecon->code }}</h2>
            <small class="text-muted">Created on: {{ date('M d Y', strtotime($bankRecon?->created_at)) }}</small>
          </div>
          <div>
            <span class="badge bg-success">Reconciled</span>
          </div>
        </div>
      </div>

      <!-- Bank Account Information -->
      <div class="card border-0 mb-3 shadow-sm">
        <div class="card-header">
          <h5 class="mb-0">Bank Account Information</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <strong>Account Name:</strong> <br>
              <span>{{ $bankRecon->bankAccount->label }}</span>
            </div>
            <div class="col-md-6">
              <strong>Account Number:</strong> <br>
              <span>{{ $bankRecon->bankAccount->bank_filter }}</span>
            </div>
            <div class="col-md-6 mt-2">
              <strong>Bank Name:</strong> <br>
              <span>{{ $bankRecon->bankAccount->bank->name }}</span>
            </div>
            {{-- <div class="col-md-6 mt-2">
              <strong>Branch:</strong> <br>
              <span>Quezon City</span>
            </div> --}}
          </div>
        </div>
      </div>

      <!-- Summary Card -->
      {{-- <div class="card border-0 mb-3 shadow-sm">
        <div class="card-header">
          <h5 class="mb-0">Reconciliation Summary</h5>
        </div>
        <div class="card-body text-center">
          <div class="row">
            <div class="col-md-4">
              <h4 class="text-success mb-0">₱ {{ number_format($totals['allocated'], 2) }}</h4>
              <small class="text-muted">Total Allocated</small>
            </div>
            <div class="col-md-4">
              <h4 class="text-warning mb-0">₱ {{ number_format($totals['outstanding'], 2) }}</h4>
              <small class="text-muted">Total Outstanding</small>
            </div>
            <div class="col-md-4">
              <h4 class="text-primary mb-0">₱ {{ number_format($totals['reconciled'], 2) }}</h4>
              <small class="text-muted">Reconciled Amount</small>
            </div>
          </div>
        </div>
      </div> --}}

      <!-- Transactions Table -->
      <div class="card border-0 mb-3 shadow-sm">
        <div class="card-header">
          <h5 class="mb-0">Reconciled Transactions</h5>
        </div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead class="table-light">
              <tr>
                <th class="dtheader">Reference</th>
                <th class="dtheader">Type</th>
                <th class="dtheader text-end">Allocated</th>
                <th class="dtheader text-end">Outstanding</th>
                <th class="dtheader">Date</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($transactions as $txn)
                <tr>
                  <td>{{ $txn['reference'] }}</td>
                  <td>{{ $txn['type'] }}</td>
                  <td class="text-end">₱ {{ number_format($txn['allocated'], 2) }}</td>
                  <td class="text-end">₱ {{ number_format($txn['outstanding'], 2) }}</td>
                  <td>{{ $txn['date'] ? \Carbon\Carbon::parse($txn['date'])->format('M d, Y') : '-' }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-3">
                    No reconciled transactions found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>



    </div>


    <div class="col-md-12 col-lg-3">
      <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>

      <!-- Action Card buttons goes here -->

      <div class="card border-0 shadow-sm mb-3">
        <div class="card-body d-grid gap-2">
          {{-- <a href="#" class="btn btn-primary">
            <i class="ti ti-edit me-1"></i> Edit Bank Recon
          </a>
          <a href="#" class="btn btn-outline-secondary">
            <i class="ti ti-file-export me-1"></i> Export to PDF
          </a>
          <a href="#" class="btn btn-outline-info">
            <i class="ti ti-refresh me-1"></i> Reconcile Again
          </a> --}}
          <a href="#"
            class="btn btn-outline-danger"
            data-bs-toggle="modal" 
            data-bs-target="#entity-delete"
            data-url="{{ route('portal.bank-recons.destroy', $bankRecon->id) }}">
            <i class="ti ti-trash me-1"></i> Delete Recon
          </a>
        </div>
      </div>

      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header">
          <h6 class="mb-0">Journal Entries</h6>
        </div>
        <div class="card-body d-grid gap-2">
          <a class="btn btn-outline-primary"
            href="{{ route('portal.journal-entries.documentIndex', [
              'model' => encrypt(get_class($bankRecon->bankTransactions)),
              'id' => encrypt($bankRecon->bankTransactions->code)
            ]) }}"
            >
            <i class="ti ti-book me-1"></i> Manage Journal Entry
          </a>
        </div>
      </div>

      <!-- Quick Info -->
      <div class="card border-0 shadow-sm">
        <div class="card-header">
          <h6 class="mb-0">Quick Info</h6>
        </div>
        <div class="card-body">
          <small class="text-muted d-block">Created by:</small>
          <strong>{{ $causer }}</strong>
          <hr>
        </div>
      </div>

      {{-- @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Acknowledgement Receipt']) --}}
    </div>
  </div>
</div>
@endsection

@section('modals')
  @include('_partials.modals.delete', ['entity' => 'Bank Recon'])
@endsection

@section('vendor-scripts')
  @include('_partials.modals.delete-js')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection
