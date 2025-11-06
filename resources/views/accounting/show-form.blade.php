@extends('_layouts.portal')

@section('title', 'View Journal Entry')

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

  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">

      <!-- Status Steps -->
      <div class="card mb-3">
        <div class="card-body">
          <div class="text-center">
            <div class="steps mt-3 mb-3">
              <span href="#" class="step-item" data-bs-toggle="tooltip" data-bs-placement="bottom">
                Draft
              </span>
              <span href="#" class="step-item" data-bs-toggle="tooltip" data-bs-placement="bottom">
                For Review
              </span>
              <span href="#" class="step-item" data-bs-toggle="tooltip" data-bs-placement="bottom">
                For Posting
              </span>
              <span href="#" class="step-item active" data-bs-toggle="tooltip" data-bs-placement="bottom">
                Posted
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Document Header -->
      <div class="card mb-4 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h3 class="card-title mb-1">Journal Entry: <span class="text-primary">JE-0002</span></h3>
            <small class="text-muted">
              Linked Document: <strong>Payment Request #PR-0001</strong> • 
              Created on <strong>November 3, 2025</strong>
            </small>
          </div>
        </div>
      </div>

      <!-- Journal Entry Summary -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header">
          <h4 class="mb-0"><i class="ti ti-file-description me-2"></i>Journal Entry Details</h4>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label summary-label">Description</label>
              <p class="mb-0 text-muted">To record construction expenses and receivables related to project Main Building.</p>
            </div>
            <div class="col-md-3">
              <label class="form-label summary-label">Date</label>
              <p class="mb-0 text-muted">2025-11-03</p>
            </div>
            <div class="col-md-3">
              <label class="form-label summary-label">Reference Code</label>
              <p class="mb-0 text-muted">JE-0002</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Journal Entry Lines -->
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="mb-0"><i class="ti ti-list-details me-2"></i> Entry Breakdown</h4>
        </div>

        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th class="dtheader">#</th>
                  <th class="dtheader">Account</th>
                  <th class="dtheader">Remarks</th>
                  <th class="dtheader text-end">Debit</th>
                  <th class="dtheader text-end">Credit</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>Accounts Receivable – Client</td>
                  <td>Progress billing for phase 1</td>
                  <td class="text-end">500,000.00</td>
                  <td class="text-end"></td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>Construction Expense</td>
                  <td>Labor and material costs</td>
                  <td class="text-end"></td>
                  <td class="text-end">450,000.00</td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>Owner’s Capital</td>
                  <td>Owner’s contribution</td>
                  <td class="text-end"></td>
                  <td class="text-end">50,000.00</td>
                </tr>
              </tbody>
              <tfoot class="table-light">
                <tr>
                  <td colspan="3" class="text-end summary-label">Total:</td>
                  <td class="text-end summary-label">500,000.00</td>
                  <td class="text-end summary-label">500,000.00</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Side Cards -->
    <div class="col-md-12 col-lg-3">
      
      <!-- Action: Manage Journal Entry -->
      <div class="card mb-3 shadow-sm">
        <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
          <h5 class="card-title mb-2 text-primary">
            <i class="ti ti-journal me-2"></i>Manage Entry
          </h5>
          <p class="text-muted small mb-3">Perform actions related to this journal entry.</p>
          <div class="d-flex flex-wrap gap-2 justify-content-center">
            <button class="btn btn-outline-primary btn-sm">
              <i class="ti ti-pencil me-1"></i>Edit
            </button>
            <button class="btn btn-outline-info btn-sm">
              <i class="ti ti-eye me-1"></i>For Review
            </button>
            <button class="btn btn-outline-danger btn-sm">
              <i class="ti ti-x me-1"></i>Reject
            </button>
            <button class="btn btn-outline-success btn-sm">
              <i class="ti ti-check me-1"></i>Post Entry
            </button>
            <button class="btn btn-outline-warning btn-sm">
              <i class="ti ti-restore me-1"></i>Unpost Entry
            </button>
          </div>
        </div>
      </div>

      <!-- Posting Details -->
      <div class="card mb-3 border-0 shadow-sm">
        <div class="card-header">
          <h5 class="mb-0"><i class="ti ti-file-check me-2"></i>Posting Details</h5>
        </div>
        <div class="card-body">
          <p class="mb-1 fw-semibold">Posted by: <span class="text-primary">Angelica Reyes</span></p>
          <p class="text-muted small mb-0">Date Posted: <strong>November 3, 2025</strong></p>
          <div class="alert alert-success mt-3 mb-0 py-2">
            <i class="ti ti-checks me-1"></i> This entry has been successfully posted to the ledger.
          </div>
        </div>
      </div>

      <!-- Review Details -->
      <div class="card mb-3 border-0 shadow-sm">
        <div class="card-header">
          <h5 class="mb-0"><i class="ti ti-user-check me-2"></i>Reviewed By</h5>
        </div>
        <div class="card-body">
          <p class="mb-1 fw-semibold">John Santos</p>
          <p class="text-muted small mb-0">
            Reviewed on <strong>November 3, 2025</strong>
          </p>
          <span class="badge bg-info mt-2">For Posting</span>
        </div>
      </div>

      <!-- Document Activity -->
      <h3>Document Activity</h3>
      <div class="card" style="max-height: 40rem">
        <div class="card-body card-body-scrollable card-body-scrollable-shadow">

        </div>
      </div>


      <!-- Approval Details -->
      {{-- <div class="card mb-3 border-0 shadow-sm">
        <div class="card-header">
          <h5 class="mb-0"><i class="ti ti-stamp me-2"></i>Approved By</h5>
        </div>
        <div class="card-body">
          <p class="mb-1 fw-semibold">Maria Dela Cruz</p>
          <p class="text-muted small mb-0">
            Approved on <strong>November 3, 2025</strong>
          </p>
          <span class="badge bg-success mt-2">Approved</span>
        </div>
      </div> --}}

    </div>

  </div>

</div>
@endsection
