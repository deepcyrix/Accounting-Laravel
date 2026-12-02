@extends('_layouts.portal')

@if ($form_type == 'edit')
  @section('title', "Edit Journal Entry")
@else
  @section('title', "Create Journal Entry")
@endif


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
  <div class="row g-2 g-lg-3">
    <div class="col-12 col-lg-9 mb-3 mb-lg-0">
      <form id="journalEntryForm"
        novalidate
        class="needs-validation"
        action="{{ $action_url }}"
        method="POST"
        enctype="multipart/form-data">
        @csrf
        @if ($form_type == 'edit')
          @method('PATCH')
        @endif
        <div class="card shadow-sm mb-4">
          <div class="card-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
            <h3 class="mb-0"><i class="ti ti-file-text me-1"></i> New Journal Entry</h3>
            <a
              href="{{ route('portal.journal-entries.documentIndex', ['model' => $modelClass, 'id' => $cipher]) }}"
              class="btn btn-outline-secondary btn-sm">
              <i class="ti ti-arrow-left me-1"></i> Back to Journal Entry List
            </a>
          </div>

          <div class="card-body">
            <div class="row mb-3 g-2">
              <div class="col-12 col-lg-8 mb-2 mb-lg-0">
                <label for="description" class="form-label required">Description</label>
                <textarea
                  class="form-control"
                  name="description"
                  id="description"
                  rows="2"
                  placeholder="Enter journal entry description..."
                  required>{{ old('description') ?? ($journalEntry->description ?? ($model->journal_description ?? '')) }}</textarea>
                @include('_partials.validation', [])
              </div>
              <div class="col-12 col-lg-4">
                <div class="mb-2">
                  <label class="form-label required">Posting Date</label>
                  <input type="date"
                    name="journal_date"
                    class="form-control"
                    value="{{ old('journal_date') ?? (isset($journalEntry) ? $journalEntry->journal_date->format('Y-m-d') : date('Y-m-d')) }}"
                    required>
                  @include('_partials.validation', [])
                </div>
                <div class="mb-0">
                  <label for="tax_date" class="form-label">Tax Date</label>
                  <input type="date"
                    name="tax_date"
                    class="form-control"
                    value="{{ old('tax_date') ?? (isset($journalEntry) && $journalEntry->tax_date ? $journalEntry->tax_date->format('Y-m-d') : '') }}">
                  @include('_partials.validation', [])
                </div>
              </div>
            </div>

            <div class="hr-text fs-5 text-muted">Tax and VAT Fields</div>

            <!-- Optional Tax and VAT Fields -->
            @if (
              $model instanceof \App\Models\Outflows\PaymentRequest ||
              $model instanceof \App\Models\Outflows\CashAdvance ||
              $model instanceof \App\Models\Outflows\ProjectCashAdvance ||
              $model instanceof \App\Models\Outflows\CashVoucher ||
              $model instanceof \App\Models\Outflows\CheckVoucher ||
              $model instanceof \App\Models\Outflows\PettyCashVoucher ||
              $model instanceof \App\Models\Outflows\TelexVoucher ||
              $model instanceof \App\Models\Outflows\Voucher ||
              $model instanceof \App\Models\Outflows\BudgetAllocation
            )
              <div class="row mb-3 g-2">
                <div class="col-12 col-sm-6">
                  <label for="vat_category" class="form-label">VAT Category</label>
                  <select
                    class="form-control form-select"
                    name="vat_category"
                    id="vat_category">
                    <option value="">-- Select VAT Category --</option>
                    <option value="domestic_purchase_of_goods" {{ old('vat_category') ?? ($journalEntry->vat_category ?? '') == 'domestic_purchase_of_goods' ? 'selected' : '' }}>
                      Domestic Purchase of Goods
                    </option>
                    <option value="domestic_purchase_of_services" {{ old('vat_category') ?? ($journalEntry->vat_category ?? '') == 'domestic_purchase_of_services' ? 'selected' : '' }}>
                      Domestic Purchase of Services
                    </option>
                    <option value="purchases_not_qualified_for_input_vat" {{ old('vat_category') ?? ($journalEntry->vat_category ?? '') == 'purchases_not_qualified_for_input_vat' ? 'selected' : '' }}>
                      Purchases Not Qualified For Input VAT
                    </option>
                    <option value="importations_of_goods" {{ old('vat_category') ?? ($journalEntry->vat_category ?? '') == 'importations_of_goods' ? 'selected' : '' }}>
                      Importations of Goods
                    </option>
                    <option value="others" {{ old('vat_category') ?? ($journalEntry->vat_category ?? '') == 'others' ? 'selected' : '' }}>
                      Others
                    </option>
                    <option value="non_deductible" {{ old('vat_category') ?? ($journalEntry->vat_category ?? '') == 'non_deductible' ? 'selected' : '' }}>
                      Non-Deductible
                    </option>
                  </select>
                  @include('_partials.validation', [])
                </div>
                <div class="col-12 col-sm-6">
                  <label for="deductibility" class="form-label">Deductibility</label>
                  <select
                    class="form-control form-select"
                    name="deductibility"
                    id="deductibility">
                    <option value="">-- Select Deductibility --</option>
                    <option value="deductible" {{ old('deductibility') ?? ($journalEntry->deductibility ?? '') == 'deductible' ? 'selected' : '' }}>Deductible</option>
                    <option value="non_deductible" {{ old('deductibility') ?? ($journalEntry->deductibility ?? '') == 'non_deductible' ? 'selected' : '' }}>Non-Deductible</option>
                  </select>
                  @include('_partials.validation', [])
                </div>
              </div>

              <div class="row mb-3 g-2">
                <div class="col-12 col-sm-6">
                  <label for="receipt_date" class="form-label">Receipt Date</label>
                  <input type="date"
                    name="receipt_date"
                    id="receipt_date"
                    class="form-control"
                    value="{{ old('receipt_date') ?? (isset($journalEntry) && $journalEntry->receipt_date ? $journalEntry->receipt_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-12 col-sm-6">
                  <label for="expense_type" class="form-label">Expense Type</label>
                  <select name="expense_type" id="expense_type" class="form-control select2_input">
                    <option value="" disabled selected>Select Expense Type</option>
                    @foreach ($expenseTypes as $expense)
                      <option value="{{ $expense->label_name }}" {{ old('expense_type') ?? ($journalEntry->expense_type ?? '') == $expense->label_name ? 'selected' : '' }}>
                        {{ $expense->label_name }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="row mb-3 g-2">
                <div class="col-12 col-sm-6">
                  <label for="si_or_number" class="form-label">SI/OR Number</label>
                  <input
                    type="text"
                    name="si_or_number"
                    id="si_or_number"
                    class="form-control"
                    value="{{ old('si_or_number') ?? ($journalEntry->si_or_number ?? '') }}"
                    maxlength="255">
                  @include('_partials.validation', [])
                </div>
              </div>
            @endif

            @if (
              $model instanceof \App\Models\Inflows\Invoice ||
              $model instanceof \App\Models\Inflows\AcknowledgementReceipt ||
              $model instanceof \App\Models\Inflows\OtherInflow
            )
              <div class="row mb-3 g-2">
                <div class="col-12 col-sm-6">
                  <label for="government_number" class="form-label">
                    Government Number
                    <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
                    data-bs-content="Enter the official government registration number associated with this record.."
                    data-bs-html="true" data-bs-trigger="hover focus">?</span>
                  </label>
                  <input
                    type="text"
                    name="government_number"
                    id="governement_number"
                    class="form-control"
                    value="{{ old('government_number') ?? (isset($journalEntry) && $journalEntry->government_number ? $journalEntry->government_number : '') }}"
                    >
                </div>
              </div>
            @endif

            <div class="row mb-3 g-2">
              <div class="col-12 col-sm-6">
                <label for="remarks" class="form-label">Remarks</label>
                <input
                  name="remarks"
                  class="form-control"
                  id="remarks"
                  value="{{ old('remarks') ?? ($journalEntry->remarks ?? '') }}"
                  maxlength="255"
                  row="3"
                  >
              </div>
              <div class="col-12 col-sm-6">
                <label for="supporting_document" class="form-label">Supporting Document</label>
                <input
                  name="supporting_document"
                  class="form-control"
                  id="supporting_document"
                  maxlength="255"
                  value="{{ old('supporting_document') ?? ($journalEntry->supporting_document ?? '') }}"
                  rows="3">
                {{-- <small class="form-text text-muted">Accepted formats: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG</small> --}}
                @include('_partials.validation', [])
              </div>
            </div>

            <div class="row mb-3 g-2">
              <div class="col-12 col-sm-6 col-lg-4">
                <label for="vat_quarter_filled" class="form-label">VAT Quarter Filed</label>
                <select
                  class="form-control form-select"
                  name="vat_quarter_filled"
                  id="vat_quarter_filled">
                  <option value="">-- Select Quarter --</option>
                  <option value="q1" {{ old('vat_quarter_filled') ?? ($journalEntry->vat_quarter_filled ?? '') == 'q1' ? 'selected' : '' }}>Q1 (Jan - Mar)</option>
                  <option value="q2" {{ old('vat_quarter_filled') ?? ($journalEntry->vat_quarter_filled ?? '') == 'q2' ? 'selected' : '' }}>Q2 (Apr - Jun)</option>
                  <option value="q3" {{ old('vat_quarter_filled') ?? ($journalEntry->vat_quarter_filled ?? '') == 'q3' ? 'selected' : '' }}>Q3 (Jul - Sep)</option>
                  <option value="q4" {{ old('vat_quarter_filled') ?? ($journalEntry->vat_quarter_filled ?? '') == 'q4' ? 'selected' : '' }}>Q4 (Oct - Dec)</option>
                </select>
                @include('_partials.validation', [])
              </div>
              <div class="col-12 col-sm-6 col-lg-4">
                <label for="itr_quarter" class="form-label">ITR Quarter</label>
                <select
                  class="form-control form-select"
                  name="itr_quarter"
                  id="itr_quarter">
                  <option value="">-- Select Quarter --</option>
                  <option value="q1" {{ old('itr_quarter') ?? ($journalEntry->itr_quarter ?? '') == 'q1' ? 'selected' : '' }}>Q1 (Jan - Mar)</option>
                  <option value="q2" {{ old('itr_quarter') ?? ($journalEntry->itr_quarter ?? '') == 'q2' ? 'selected' : '' }}>Q2 (Apr - Jun)</option>
                  <option value="q3" {{ old('itr_quarter') ?? ($journalEntry->itr_quarter ?? '') == 'q3' ? 'selected' : '' }}>Q3 (Jul - Sep)</option>
                  <option value="q4" {{ old('itr_quarter') ?? ($journalEntry->itr_quarter ?? '') == 'q4' ? 'selected' : '' }}>Q4 (Oct - Dec)</option>
                </select>
                @include('_partials.validation', [])
              </div>
              <div class="col-12 col-sm-6 col-lg-4">
                <label for="ewt_quarter" class="form-label">EWT Quarter</label>
                <select
                  class="form-control form-select"
                  name="ewt_quarter"
                  id="ewt_quarter">
                  <option value="">-- Select Quarter --</option>
                  <option value="q1" {{ old('ewt_quarter') ?? ($journalEntry->ewt_quarter ?? '') == 'q1' ? 'selected' : '' }}>Q1 (Jan - Mar)</option>
                  <option value="q2" {{ old('ewt_quarter') ?? ($journalEntry->ewt_quarter ?? '') == 'q2' ? 'selected' : '' }}>Q2 (Apr - Jun)</option>
                  <option value="q3" {{ old('ewt_quarter') ?? ($journalEntry->ewt_quarter ?? '') == 'q3' ? 'selected' : '' }}>Q3 (Jul - Sep)</option>
                  <option value="q4" {{ old('ewt_quarter') ?? ($journalEntry->ewt_quarter ?? '') == 'q4' ? 'selected' : '' }}>Q4 (Oct - Dec)</option>
                </select>
                @include('_partials.validation', [])
              </div>
            </div>

            <hr>

            <!-- Repeater Table for Journal Items -->
            <div class="table-responsive">
              @livewire('core.journal-entry.form.journal-entry-line-repeater', [
                'journal_entry_id' => isset($journalEntry) ? $journalEntry->id : null,
                'model' => $model,
                'hasCustomer' => $hasCustomer,
                'hasVendor' => $hasVendor,
              ])
            </div>

            {{-- <div class="text-end mt-3">
              <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Save Journal Entry</button>
            </div> --}}
          </div>
        </div>
      </form>
    </div>

    <div class="col-12 col-lg-3">
      <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>

      @include('_partials.form-group-buttons', [
        // 'submitText' => 'Set For Approval',
        // 'submitIcon' => 'circle-dashed-check',
        'removeSubmit' => false
      ])

      <!-- Suggested Amount Card -->
      <div class="card shadow-sm mb-3 border-0">
        <div class="card-header">
          <h6 class="mb-0"><i class="ti ti-bulb me-1"></i> Suggested Amount</h6>
        </div>
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label text-muted small">Document Total</label>
            <div class="h5 fw-bold text-primary">
              {{ format2Dec($model->{$model->journal_amount_column}) }}
            </div>
          </div>

          <hr class="my-2">

          <div class="mb-3">
            <label class="form-label text-muted small">Remaining Balance</label>
            <div class="h5 fw-bold text-warning">
              {{ format2Dec($model->remainingJournalEntryAmount($model->journal_amount_column)) }}
            </div>
            <small class="text-muted">Amount still needed to be journaled</small>
          </div>

          <hr class="my-2">

          {{-- <div class="mb-3">
            <label class="form-label text-muted small">Suggested Debit</label>
            <div class="h6 fw-bold text-success" id="suggested-debit">
              {{ format2Dec($model->remainingJournalEntryAmount($model->journal_amount_column)) }}
            </div>
          </div>

          <div class="mb-0">
            <label class="form-label text-muted small">Suggested Credit</label>
            <div class="h6 fw-bold text-danger" id="suggested-credit">
              {{ format2Dec($model->remainingJournalEntryAmount($model->journal_amount_column)) }}
            </div>
          </div> --}}

          <small class="text-muted d-block mt-2">
            <i class="ti ti-info-circle me-1"></i> Adjust the amounts based on your accounting needs
          </small>
        </div>
      </div>
    </div>
  </div>


</div>

@endsection

@section('vendor-scripts')
  @include('_partials.validation-js')
@endsection

@section('page-scripts')
<script>
  $('.select2_input').select2({
    dropdownAutoWidth: true,
    width: '100%',
  });

  $('#draft-btn').click(function() {
    addHiddenInput('submit_status', 'draft');
    const form = document.getElementById('journalEntryForm');
    const event = new Event('submit', { bubbles: true, cancelable: true });
    form.dispatchEvent(event);
  });

  function addHiddenInput(name, value) {
    let input = $('#journalEntryForm').find('input[name="' + name + '"]');

    if (input.length === 0) {
      $('#journalEntryForm').append('<input type="hidden" name="' + name + '" value="' + value + '">');
    } else {
      input.val(value);
    }
  }
</script>
@endsection
