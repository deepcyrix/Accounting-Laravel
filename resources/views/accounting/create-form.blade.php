@extends('_layouts.portal')

@section('title', 'Create Journal Entry')

@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/forms/repeater.css') }}">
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
  .total-field {
    font-weight: 600;
    font-size: 1rem;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">

  <!-- Journal Entry Form -->
  <form id="journalEntryForm">
    <div class="card shadow-sm mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0"><i class="ti ti-file-text me-1"></i> New Journal Entry</h3>
        <a href="#" class="btn btn-outline-secondary">
          <i class="ti ti-arrow-left me-1"></i> Back to Document
        </a>
      </div>

      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-8">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" rows="2" placeholder="Enter journal entry description..."></textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label">Date</label>
            <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
          </div>
        </div>

        <hr>

        <!-- Repeater Table for Journal Items -->
        <div class="table-responsive">
          <table class="table table-bordered align-middle" id="journalRepeater">
            <thead class="table-light">
              <tr>
                <th class="dtheader" style="width: 35%">Account</th>
                <th class="dtheader" style="width: 20%">Remarks</th>
                <th class="dtheader" style="width: 15%">Debit</th>
                <th class="dtheader" style="width: 15%">Credit</th>
                <th style="width: 10%" class="dtheader text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <select class="form-select">
                    <option value="">Select Account</option>
                    <option value="1001">Cash on Hand</option>
                    <option value="1101">Accounts Receivable</option>
                    <option value="2001">Accounts Payable</option>
                    <option value="3001">Capital</option>
                    <option value="5001">Construction Expense</option>
                  </select>
                </td>
                <td><input type="text" class="form-control" placeholder="Optional remark"></td>
                <td><input type="number" class="form-control debit" placeholder="0.00" min="0" step="0.01"></td>
                <td><input type="number" class="form-control credit" placeholder="0.00" min="0" step="0.01"></td>
                <td class="text-center">
                  <button type="button" class="btn btn-outline-danger remove-row"><i class="ti ti-trash"></i></button>
                </td>
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="5">
                  <button type="button" class="btn btn-outline-primary" id="addRow">
                    <i class="ti ti-plus"></i> Add Line
                  </button>
                </td>
              </tr>
              <tr class="table-light">
                <td colspan="2" class="text-end total-field">Total:</td>
                <td><input type="text" class="form-control text-end total-field" id="totalDebit" value="0.00" readonly></td>
                <td><input type="text" class="form-control text-end total-field" id="totalCredit" value="0.00" readonly></td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="text-end mt-3">
          <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Save Journal Entry</button>
          <a href="#" class="btn btn-outline-secondary">Cancel</a>
        </div>
      </div>
    </div>
  </form>

</div>

@endsection

@section('scripts')
<script>
  // Add new line
  document.getElementById('addRow').addEventListener('click', function () {
    const tableBody = document.querySelector('#journalRepeater tbody');
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
      <td>
        <select class="form-select">
          <option value="">Select Account</option>
          <option value="1001">Cash on Hand</option>
          <option value="1101">Accounts Receivable</option>
          <option value="2001">Accounts Payable</option>
          <option value="3001">Capital</option>
          <option value="5001">Construction Expense</option>
        </select>
      </td>
      <td><input type="text" class="form-control" placeholder="Optional remark"></td>
      <td><input type="number" class="form-control debit" placeholder="0.00" min="0" step="0.01"></td>
      <td><input type="number" class="form-control credit" placeholder="0.00" min="0" step="0.01"></td>
      <td class="text-center">
        <button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="ti ti-trash"></i></button>
      </td>
    `;
    tableBody.appendChild(newRow);
  });

  // Remove row
  document.addEventListener('click', function (e) {
    if (e.target.closest('.remove-row')) {
      e.target.closest('tr').remove();
      calculateTotals();
    }
  });

  // Calculate totals dynamically
  document.addEventListener('input', function (e) {
    if (e.target.classList.contains('debit') || e.target.classList.contains('credit')) {
      calculateTotals();
    }
  });

  function calculateTotals() {
    let totalDebit = 0;
    let totalCredit = 0;
    document.querySelectorAll('.debit').forEach(el => totalDebit += parseFloat(el.value) || 0);
    document.querySelectorAll('.credit').forEach(el => totalCredit += parseFloat(el.value) || 0);
    document.getElementById('totalDebit').value = totalDebit.toFixed(2);
    document.getElementById('totalCredit').value = totalCredit.toFixed(2);
  }
</script>
@endsection
