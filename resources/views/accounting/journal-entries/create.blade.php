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
    .je-workspace .table td,
    .je-workspace .table th {
      vertical-align: middle;
    }
    .je-workspace .total-field {
      font-weight: 600;
      font-size: 1rem;
    }
    .je-topbar {
      gap: .75rem;
    }
    .je-topbar .je-title {
      font-size: 1.05rem;
      font-weight: 700;
      margin: 0;
      line-height: 1.2;
      text-transform: uppercase;
      letter-spacing: .04em;
      color: #212529;
    }
    .je-topbar .je-subtitle {
      font-size: .8rem;
      color: #6c757d;
      margin-top: .15rem;
    }
    .je-compact-label {
      font-size: .72rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .02em;
      color: #6c757d;
      margin-bottom: .2rem;
    }
    .je-context-chip {
      background: #f8f9fa;
      border: 1px solid #dee2e6;
      border-radius: .375rem;
      padding: .45rem .6rem;
      height: 100%;
    }
    .je-context-chip .value {
      font-weight: 700;
      font-size: .95rem;
      line-height: 1.2;
    }
    .je-context-chip.compact {
      padding: .25rem .5rem;
      height: auto;
    }
    .je-context-chip.compact .je-compact-label {
      font-size: .62rem;
      margin-bottom: .1rem;
    }
    .je-context-chip.compact .value {
      font-size: .8rem;
    }
    .je-more-details {
      border: 1px dashed #ced4da;
      border-radius: .375rem;
      background: #fcfcfd;
    }
    .je-more-details > summary {
      cursor: pointer;
      padding: .65rem .85rem;
      font-weight: 600;
      color: #495057;
      user-select: none;
      list-style: none;
    }
    .je-more-details > summary::-webkit-details-marker {
      display: none;
    }
    .je-more-details > summary .summary-hint {
      font-size: .78rem;
      font-weight: 400;
      color: #6c757d;
      margin-left: .35rem;
    }
    .je-more-details[open] > summary {
      border-bottom: 1px solid #dee2e6;
      background: #f8f9fa;
    }
    .je-more-details .details-body {
      padding: .85rem;
    }
    .je-grid-wrap .table-responsive,
    .je-grid-wrap {
      width: 100%;
    }
    .je-topbar-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: flex-end;
      gap: .5rem;
      margin-left: auto;
    }
    @media (max-width: 991.98px) {
      .je-topbar-actions {
        width: 100%;
        margin-left: 0;
        margin-top: .75rem;
        justify-content: flex-start;
      }
    }
  </style>
@endsection

@section('content')
@php
  $isGeneral = ! $hasCustomer && ! $hasVendor;
  $isBankTransaction = $model instanceof \App\Models\Banking\BankTransaction;

  $isOutflowModel = $isGeneral || $isBankTransaction ||
    $model instanceof \App\Models\Outflows\PaymentRequest ||
    $model instanceof \App\Models\Outflows\CashAdvance ||
    $model instanceof \App\Models\Outflows\ProjectCashAdvance ||
    $model instanceof \App\Models\Outflows\CashVoucher ||
    $model instanceof \App\Models\Outflows\CheckVoucher ||
    $model instanceof \App\Models\Outflows\PettyCashVoucher ||
    $model instanceof \App\Models\Outflows\TelexVoucher ||
    $model instanceof \App\Models\Outflows\Voucher ||
    $model instanceof \App\Models\Outflows\BudgetAllocation;

  $isInflowGovModel = $isGeneral || $isBankTransaction ||
    $model instanceof \App\Models\Inflows\Invoice ||
    $model instanceof \App\Models\Inflows\AcknowledgementReceipt ||
    $model instanceof \App\Models\Inflows\OtherInflow;

  $moreDetailsOpen = filled(old('vat_category')) ||
    filled(old('deductibility')) ||
    filled(old('receipt_date')) ||
    filled(old('expense_type')) ||
    filled(old('government_number')) ||
    filled(old('remarks')) ||
    filled(old('supporting_document')) ||
    filled(old('vat_quarter_filled')) ||
    filled(old('itr_quarter')) ||
    filled(old('ewt_quarter')) ||
    $errors->has('vat_category') ||
    $errors->has('deductibility') ||
    $errors->has('receipt_date') ||
    $errors->has('expense_type') ||
    $errors->has('government_number') ||
    $errors->has('remarks') ||
    $errors->has('supporting_document') ||
    $errors->has('vat_quarter_filled') ||
    $errors->has('itr_quarter') ||
    $errors->has('ewt_quarter') ||
    filled($journalEntry->vat_category ?? null) ||
    filled($journalEntry->deductibility ?? null) ||
    filled($journalEntry->receipt_date ?? null) ||
    filled($journalEntry->expense_type ?? null) ||
    filled($journalEntry->government_number ?? null) ||
    filled($journalEntry->remarks ?? null) ||
    filled($journalEntry->supporting_document ?? null) ||
    filled($journalEntry->vat_quarter_filled ?? null) ||
    filled($journalEntry->itr_quarter ?? null) ||
    filled($journalEntry->ewt_quarter ?? null);
@endphp
<div class="container-fluid px-4 je-workspace">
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
      <div class="card-header py-3">
        <div class="je-topbar w-100">
          {{-- Top row: Title/Code on the left, action buttons on the right --}}
          <div class="d-flex flex-column flex-lg-row align-items-lg-center w-100">
            <div class="me-auto">
              <h3 class="je-title mb-0">
                {{ $form_type == 'edit' ? 'Edit Journal Entry' : 'New Journal Entry' }}
              </h3>
              <div class="je-subtitle">
                {{ $model->code ?? 'Journal Entry' }}
              </div>
            </div>

            {{-- Right Side: Buttons --}}
            <div class="je-topbar-actions mt-3 mt-lg-0">
              <a
                href="{{ ($form_type == 'edit' && isset($journalEntry))
                  ? route('portal.journal-entries.show', ['journal_entry' => $journalEntry, 'model' => $modelClass, 'id' => $cipher])
                  : route('portal.journal-entries.documentIndex', ['model' => $modelClass, 'id' => $cipher]) }}"
                class="btn btn-outline-secondary btn-sm">
                <i class="ti ti-arrow-left me-1"></i> Back
              </a>
              <button
                id="draft-btn"
                type="button"
                class="btn btn-primary btn-sm"
                data-cy="draft-btn">
                <i class="ti ti-vocabulary me-1"></i> Save
              </button>
            </div>
          </div>

          {{-- Bottom row: compact summary --}}
          <div class="d-flex flex-wrap align-items-center mt-2 small" style="gap:1rem;color:#6c757d;">
            <span>Document Total: <span class="badge" style="background:transparent;border:1px solid #0d6efd;color:#0d6efd;">{{ format2Dec($model->{$model->journal_amount_column}) }}</span></span>
            <span>Remaining Balance: <span class="badge" style="background:transparent;border:1px solid #d39e00;color:#d39e00;">{{ format2Dec($model->remainingJournalEntryAmount($model->journal_amount_column)) }}</span></span>
          </div>
        </div>
      </div>

      <div class="card-body">
        <div class="alert-container mb-3" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>

        @php
          $projectOptions = \App\Models\Project::organizationWide()
            ->select(['id','name','code','created_at'])
            ->where('is_active', true)
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->orderBy('created_at')
            ->get()
            ->unique('name')
            ->sortByDesc(function($project) { return \Illuminate\Support\Str::endsWith($project->code, '00000') ? 1 : 0; })
            ->pluck('name', 'id')
            ->toArray();
          $sharedValues = [
            'journal_date' => old('journal_date') ?? (isset($journalEntry) ? $journalEntry->journal_date->format('Y-m-d') : date('Y-m-d')),
            'tax_date' => old('tax_date') ?? (isset($journalEntry) && $journalEntry->tax_date ? $journalEntry->tax_date->format('Y-m-d') : ''),
            'description' => old('description') ?? ($journalEntry->description ?? ($model->journal_description ?? '')),
            'project_id' => old('project_id') ?? ($journalEntry->project_id ?? ($model->project_id ?? '')),
            'vat_category' => old('vat_category') ?? ($journalEntry->vat_category ?? ''),
            'deductibility' => old('deductibility') ?? ($journalEntry->deductibility ?? ''),
            'receipt_date' => old('receipt_date') ?? (isset($journalEntry) && $journalEntry->receipt_date ? $journalEntry->receipt_date->format('Y-m-d') : ''),
            'expense_type' => old('expense_type') ?? ($journalEntry->expense_type ?? ''),
            'government_number' => old('government_number') ?? ($journalEntry->government_number ?? ''),
            'remarks' => old('remarks') ?? ($journalEntry->remarks ?? ''),
            'supporting_document' => old('supporting_document') ?? ($journalEntry->supporting_document ?? ''),
            'vat_quarter_filled' => old('vat_quarter_filled') ?? ($journalEntry->vat_quarter_filled ?? ''),
            'itr_quarter' => old('itr_quarter') ?? ($journalEntry->itr_quarter ?? ''),
            'ewt_quarter' => old('ewt_quarter') ?? ($journalEntry->ewt_quarter ?? ''),
          ];
        @endphp

        {{-- Canonical shared values submitted to backend (kept in sync with table row inputs) --}}
        <input type="hidden" name="journal_date" id="je-shared-journal_date" value="{{ $sharedValues['journal_date'] }}" required>
        <input type="hidden" name="tax_date" id="je-shared-tax_date" value="{{ $sharedValues['tax_date'] }}">
        <input type="hidden" name="description" id="je-shared-description" value="{{ $sharedValues['description'] }}" required>
        <input type="hidden" name="project_id" id="je-shared-project_id" value="{{ $sharedValues['project_id'] }}">
        <input type="hidden" name="vat_category" id="je-shared-vat_category" value="{{ $sharedValues['vat_category'] }}">
        <input type="hidden" name="deductibility" id="je-shared-deductibility" value="{{ $sharedValues['deductibility'] }}">
        <input type="hidden" name="receipt_date" id="je-shared-receipt_date" value="{{ $sharedValues['receipt_date'] }}">
        <input type="hidden" name="expense_type" id="je-shared-expense_type" value="{{ $sharedValues['expense_type'] }}">
        <input type="hidden" name="government_number" id="je-shared-government_number" value="{{ $sharedValues['government_number'] }}">
        <input type="hidden" name="remarks" id="je-shared-remarks" value="{{ $sharedValues['remarks'] }}">
        <input type="hidden" name="supporting_document" id="je-shared-supporting_document" value="{{ $sharedValues['supporting_document'] }}">
        <input type="hidden" name="vat_quarter_filled" id="je-shared-vat_quarter_filled" value="{{ $sharedValues['vat_quarter_filled'] }}">
        <input type="hidden" name="itr_quarter" id="je-shared-itr_quarter" value="{{ $sharedValues['itr_quarter'] }}">
        <input type="hidden" name="ewt_quarter" id="je-shared-ewt_quarter" value="{{ $sharedValues['ewt_quarter'] }}">

        <div class="mb-2">
          @foreach (['journal_date','description','tax_date','project_id','vat_category','deductibility','receipt_date','expense_type','government_number','remarks','supporting_document','vat_quarter_filled','itr_quarter','ewt_quarter'] as $sharedField)
            @include('_partials.validation', ['field' => $sharedField])
          @endforeach
        </div>

        <div class="je-grid-wrap mb-3">
          @livewire('core.journal-entry.form.journal-entry-line-repeater', [
              'journal_entry_id' => isset($journalEntry) ? $journalEntry->id : null,
              'model' => $model,
              'hasCustomer' => $hasCustomer,
              'hasVendor' => $hasVendor,
              'shared' => $sharedValues,
              'isOutflowModel' => $isOutflowModel,
              'isInflowGovModel' => $isInflowGovModel,
              'isGeneral' => $isGeneral,
              'expenseTypes' => $expenseTypes ?? [],
              'showProject' => true,
              'projectOptions' => $projectOptions,
              'editableProject' => true,
            ])
        </div>
      </div>
    </div>
  </form>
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
