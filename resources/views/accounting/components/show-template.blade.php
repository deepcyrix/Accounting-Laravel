@props([
  'type' => null,
])

@extends('_layouts.portal')

@section('title', 'View Journal Entry')

@section('vendor-styles')
@include('_partials.tables.styles.header-dark')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@include('_partials.solarform-style')
<style>
  .je-workspace .table td,
  .je-workspace .table th {
    vertical-align: middle;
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
  .je-readonly-value {
    font-size: .9rem;
    color: #212529;
    min-height: 1.25rem;
  }
  .je-grid-wrap .table-responsive,
  .je-grid-wrap {
    width: 100%;
  }
  .je-line-grid { font-size: .85rem; margin-bottom: 0; width: max-content; min-width: 100%; }
  .je-line-grid th, .je-line-grid td { padding: .55rem .65rem; vertical-align: middle; white-space: nowrap; }
  .je-line-grid thead th { font-size: .72rem; font-weight: 600; white-space: nowrap; background: #f8f9fa; }
  .je-line-grid tfoot td { background: #f8f9fa; font-weight: 600; }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 je-workspace">

  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">

      <!-- Status Steps -->
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $journalEntry])
        </div>
      </div>


      @php
        $isOutflowModel = $model instanceof \App\Models\Outflows\PaymentRequest ||
          $model instanceof \App\Models\Outflows\CashAdvance ||
          $model instanceof \App\Models\Outflows\ProjectCashAdvance ||
          $model instanceof \App\Models\Outflows\CashVoucher ||
          $model instanceof \App\Models\Outflows\CheckVoucher ||
          $model instanceof \App\Models\Outflows\PettyCashVoucher ||
          $model instanceof \App\Models\Outflows\TelexVoucher ||
          $model instanceof \App\Models\Outflows\Voucher ||
          $model instanceof \App\Models\Outflows\BudgetAllocation;

        $isInflowGovModel = $model instanceof \App\Models\Inflows\Invoice ||
          $model instanceof \App\Models\Inflows\AcknowledgementReceipt ||
          $model instanceof \App\Models\Inflows\OtherInflow;

        $hasMoreDetails = filled($journalEntry->vat_category ?? null) ||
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

      <div class="card shadow-sm mb-4">
        <div class="card-header py-3">
          <div class="d-flex flex-column flex-lg-row align-items-lg-center je-topbar w-100">
            <div class="me-auto">
              <h3 class="je-title mb-0">Journal Entry</h3>
              <div class="je-subtitle">
                {{ $journalEntry->code }}
                @if ($type === 'journal-entry' && isset($modelClass) && isset($model))
                  <span class="text-muted mx-1">•</span>
                  Linked: <a href="{{ $model->route_link }}" target="_blank" class="text-primary fw-semibold">#{{ $model->code }}</a>
                @elseif ($type === 'journal-entry-summary' && $journalEntry->journable)
                  <span class="text-muted mx-1">•</span>
                  Linked: <a href="{{ $journalEntry->journable->route_link }}" target="_blank" class="text-primary fw-semibold">#{{ $journalEntry->journable->code }}</a>
                @elseif ($type === 'manual-journal')
                  <span class="text-muted mx-1">•</span>
                  Manual Journal
                @endif
              </div>
            </div>
          </div>
        </div>

        <div id="form-printable" class="card-body">
          <div class="row mb-3 mt-3">
            <div class="col-12">
              <div class="d-flex flex-wrap align-items-center mb-3" style="gap:1rem;font-size:.85rem;color:#6c757d;">
                <span>Document Total:
                  <span class="font-weight-bold text-primary">
                    @if(isset($model) && isset($model->journal_amount_column))
                      {{ format2Dec($model->{$model->journal_amount_column}) }}
                    @else
                      {{ format2Dec($journalEntry->debit_amount) }}
                    @endif
                  </span>
                </span>
                <span>Remaining Balance:
                  <span class="font-weight-bold text-warning">
                    @if(isset($model) && isset($model->journal_amount_column) && method_exists($model, 'remainingJournalEntryAmount'))
                      {{ format2Dec($model->remainingJournalEntryAmount($model->journal_amount_column)) }}
                    @else
                      —
                    @endif
                  </span>
                </span>
              </div>
            </div>
          </div>

          @php
            $isGeneral = ! $hasCustomer && ! $hasVendor;
            $showProject = filled($journalEntry->project_id);
            $showGov = $isInflowGovModel || $hasCustomer || $isGeneral;
            $showOutflow = $isOutflowModel || $hasVendor || $isGeneral;
            $showCounterparty = $hasCustomer || $hasVendor || $isGeneral;
            $shared = [
              'journal_date' => $journalEntry->journal_date ? date('Y-m-d', strtotime($journalEntry->journal_date)) : '—',
              'tax_date' => $journalEntry->tax_date ? date('Y-m-d', strtotime($journalEntry->tax_date)) : '—',
              'description' => $journalEntry->description ?: '—',
              'project_name' => optional($journalEntry->project)->name ?: '—',
              'vat_category' => $journalEntry->vat_category ? str_replace('_',' ', ucwords($journalEntry->vat_category,'_')) : '—',
              'deductibility' => $journalEntry->deductibility ? str_replace('_',' ', ucwords($journalEntry->deductibility,'_')) : '—',
              'receipt_date' => $journalEntry->receipt_date ? date('Y-m-d', strtotime($journalEntry->receipt_date)) : '—',
              'government_number' => $journalEntry->government_number ?: '—',
              'remarks' => $journalEntry->remarks ?: '—',
              'supporting_document' => $journalEntry->supporting_document ?: '—',
              'vat_quarter_filled' => $journalEntry->vat_quarter_filled ? strtoupper($journalEntry->vat_quarter_filled) : '—',
              'itr_quarter' => $journalEntry->itr_quarter ? strtoupper($journalEntry->itr_quarter) : '—',
              'ewt_quarter' => $journalEntry->ewt_quarter ? strtoupper($journalEntry->ewt_quarter) : '—',
            ];
          @endphp

          <div class="je-grid-wrap mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="je-compact-label mb-0">Journal Entry Table</div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered table-sm align-middle je-line-grid mb-0" id="journalShowTable">
                <thead>
                  <tr>
                    @if ($showOutflow)
                      <th class="dtheader">Tax Date</th>
                      @if ($showCounterparty)
                        <th class="dtheader">Name</th>
                        <th class="dtheader">TIN</th>
                        <th class="dtheader">Address</th>
                      @endif
                      <th class="dtheader">Description</th>
                      <th class="dtheader">VAT Category</th>
                      <th class="dtheader">Deductibility</th>
                      @if ($showProject)
                        <th class="dtheader">Project Name</th>
                      @endif
                      <th class="dtheader">GL Account</th>
                      <th class="dtheader text-end">Debit</th>
                      <th class="dtheader text-end">Credit</th>
                      <th class="dtheader">Supporting Doc</th>
                      <th class="dtheader">Posting Date</th>
                      <th class="dtheader">Remarks</th>
                      <th class="dtheader">VAT Qtr</th>
                      <th class="dtheader">ITR Qtr</th>
                      <th class="dtheader">EWT Qtr</th>
                      <th class="dtheader">Receipt Date</th>
                    @else
                      <th class="dtheader">Tax Date</th>
                      @if ($showCounterparty)
                        <th class="dtheader">Name</th>
                        <th class="dtheader">TIN</th>
                        <th class="dtheader">Address</th>
                      @endif
                      <th class="dtheader">Description</th>
                      @if ($showProject)
                        <th class="dtheader">Project Name</th>
                      @endif
                      <th class="dtheader">GL Account</th>
                      <th class="dtheader text-end">Debit</th>
                      <th class="dtheader text-end">Credit</th>
                      <th class="dtheader">Supporting Doc</th>
                      <th class="dtheader">Posting Date</th>
                      <th class="dtheader">Remarks</th>
                      <th class="dtheader">VAT Qtr</th>
                      <th class="dtheader">ITR Qtr</th>
                      <th class="dtheader">EWT Qtr</th>
                    @endif
                  </tr>
                </thead>
                <tbody>
                  @foreach ($journalEntry->lines as $item)
                    @php $isFirst = $loop->first; @endphp
                    <tr>
                      @if ($showOutflow)
                        <td>{{ $isFirst ? $shared['tax_date'] : $shared['tax_date'] }}</td>
                        @if ($showCounterparty)
                          @php
                            $party = $item->customer ?? $item->vendor;
                            $partyAddr = optional(optional($party)->primaryAddress())->entry_display
                              ?: optional(optional($party)->billingAddress())->entry_display
                              ?: optional(optional(optional($party)->addresses)->first())->entry_display
                              ?: '—';
                          @endphp
                          <td>{{ optional($party)->entry ?? '—' }}</td>
                          <td>{{ optional($party)->tin ?: '—' }}</td>
                          <td><div style="max-width:220px; max-height:3.5em; overflow:auto; white-space:normal; font-size:.82rem;">{{ $partyAddr }}</div></td>
                        @endif
                        <td title="{{ $shared['description'] !== '—' ? $journalEntry->description : '' }}">{{ $shared['description'] !== '—' ? \Illuminate\Support\Str::limit($shared['description'], 50, '…') : '—' }}</td>
                        <td>{{ $shared['vat_category'] }}</td>
                        <td>{{ $shared['deductibility'] }}</td>
                        @if ($showProject)
                          <td>{{ $shared['project_name'] }}</td>
                        @endif
                        <td>
                          @if($item->chartOfAccount)
                            @if ($item->chartOfAccount->display_code)
                              <span class="text-muted">{{ $item->chartOfAccount->display_code }}</span>
                            @endif
                            @if ($item->chartOfAccount->label_name)
                              <span class="fw-semibold" title="{{ $item->chartOfAccount->label_name }}">{{ \Illuminate\Support\Str::limit($item->chartOfAccount->label_name, 50, '…') }}</span>
                            @endif
                          @else
                            <span class="text-muted">No account</span>
                          @endif
                        </td>
                        <td class="text-end">{{ $item->debit != 0 ? format2Dec($item->debit) : '' }}</td>
                        <td class="text-end">{{ $item->credit != 0 ? format2Dec($item->credit) : '' }}</td>
                        <td title="{{ $shared['supporting_document'] !== '—' ? $journalEntry->supporting_document : '' }}">{{ $shared['supporting_document'] !== '—' ? \Illuminate\Support\Str::limit($shared['supporting_document'], 50, '…') : '—' }}</td>
                        <td>{{ $shared['journal_date'] }}</td>
                        <td title="{{ $shared['remarks'] !== '—' ? $journalEntry->remarks : '' }}">{{ $shared['remarks'] !== '—' ? \Illuminate\Support\Str::limit($shared['remarks'], 50, '…') : '—' }}</td>
                        <td>{{ $shared['vat_quarter_filled'] }}</td>
                        <td>{{ $shared['itr_quarter'] }}</td>
                        <td>{{ $shared['ewt_quarter'] }}</td>
                        <td>{{ $shared['receipt_date'] }}</td>
                      @else
                        <td>{{ $shared['tax_date'] }}</td>
                        @if ($showCounterparty)
                          @php
                            $party = $item->customer ?? $item->vendor;
                            $partyAddr = optional(optional($party)->primaryAddress())->entry_display
                              ?: optional(optional($party)->billingAddress())->entry_display
                              ?: optional(optional(optional($party)->addresses)->first())->entry_display
                              ?: '—';
                          @endphp
                          <td>{{ optional($party)->entry ?? '—' }}</td>
                          <td>{{ optional($party)->tin ?: '—' }}</td>
                          <td><div style="max-width:220px; max-height:3.5em; overflow:auto; white-space:normal; font-size:.82rem;">{{ $partyAddr }}</div></td>
                        @endif
                        <td title="{{ $shared['description'] !== '—' ? $journalEntry->description : '' }}">{{ $shared['description'] !== '—' ? \Illuminate\Support\Str::limit($shared['description'], 50, '…') : '—' }}</td>
                        @if ($showProject)
                          <td>{{ $shared['project_name'] }}</td>
                        @endif
                        <td>
                          @if($item->chartOfAccount)
                            @if ($item->chartOfAccount->display_code)
                              <span class="text-muted">{{ $item->chartOfAccount->display_code }}</span>
                            @endif
                            @if ($item->chartOfAccount->label_name)
                              <span class="fw-semibold" title="{{ $item->chartOfAccount->label_name }}">{{ \Illuminate\Support\Str::limit($item->chartOfAccount->label_name, 50, '…') }}</span>
                            @endif
                          @else
                            <span class="text-muted">No account</span>
                          @endif
                        </td>
                        <td class="text-end">{{ $item->debit != 0 ? format2Dec($item->debit) : '' }}</td>
                        <td class="text-end">{{ $item->credit != 0 ? format2Dec($item->credit) : '' }}</td>
                        <td title="{{ $shared['supporting_document'] !== '—' ? $journalEntry->supporting_document : '' }}">{{ $shared['supporting_document'] !== '—' ? \Illuminate\Support\Str::limit($shared['supporting_document'], 50, '…') : '—' }}</td>
                        <td>{{ $shared['journal_date'] }}</td>
                        <td title="{{ $shared['remarks'] !== '—' ? $journalEntry->remarks : '' }}">{{ $shared['remarks'] !== '—' ? \Illuminate\Support\Str::limit($shared['remarks'], 50, '…') : '—' }}</td>
                        <td>{{ $shared['vat_quarter_filled'] }}</td>
                        <td>{{ $shared['itr_quarter'] }}</td>
                        <td>{{ $shared['ewt_quarter'] }}</td>
                      @endif
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    @php
                      $beforeDebitCols = 1 + ($showCounterparty ? 3 : 0) + 1 + ($showOutflow ? 2 : 0) + ($showProject ? 1 : 0) + 1;
                      $afterDebitCols = $showOutflow ? (1+1+1+3+1) : (1+1+1+3);
                    @endphp
                    <td colspan="{{ $beforeDebitCols }}" class="text-end fw-semibold">Total</td>
                    <td class="text-end fw-semibold">{{ format2Dec($journalEntry->debit_amount) }}</td>
                    <td class="text-end fw-semibold">{{ format2Dec($journalEntry->credit_amount) }}</td>
                    <td colspan="{{ $afterDebitCols }}"></td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- Detailed Activity Log (Value Changes) -->
      <div class="row mt-2">
        <div class="col-md-12 col-lg-12">
          {{-- @livewire('activity-log.document-log', ['model' => $journalEntry]) --}}
          @livewire('activity-log.document-log', ['model' => $journalEntry, 'related' => ['lines']])
        </div>
      </div>

    </div>


    <!-- Side Cards -->
    <div class="col-md-12 col-lg-3">

      <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>

      <!-- Actions -->
      <div class="card mb-3 shadow-sm">
        <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">

          @canany(['update journal-entries'])
          @if (
            $journalEntry->latestStatus->name == 'Draft' ||
            $journalEntry->latestStatus->name == 'For Review'
            )
            @can('update journal-entries')
            <!-- Edit Button -->
            <div class="col-12">
              <div class="d-grid gap-2">
                @if ($type === 'journal-entry' && isset($modelClass) && isset($model))
                  <a href="{{ route('portal.journal-entries.edit', ['journal_entry' => $journalEntry, 'model' => $modelClass, 'id' => encrypt($model->code)]) }}"
                    class="btn btn-outline-primary mb-1">
                    <i class="ti ti-edit icon"></i>
                    <span>Edit Entry</span>
                  </a>
                @elseif ($type === 'manual-journal')
                  <a href="{{ route('portal.manual-journals.edit', ['journal_entry' => $journalEntry]) }}"
                    class="btn btn-outline-primary mb-1">
                    <i class="ti ti-edit icon"></i>
                    <span>Edit Entry</span>
                  </a>
                @elseif ($type === 'journal-entry-summary')
                  @if ($journalEntry->journable)
                    <a href="{{ route('portal.journal-entry-summaries.edit', ['journal_entry' => $journalEntry, 'model' => encrypt(get_class($journalEntry->journable)), 'id' => encrypt($journalEntry->journable->code)]) }}"
                      class="btn btn-outline-primary mb-1">
                      <i class="ti ti-edit icon"></i>
                      <span>Edit Entry</span>
                    </a>
                  @else
                    <a href="{{ route('portal.journal-entry-summaries.edit', ['journal_entry' => $journalEntry]) }}"
                      class="btn btn-outline-primary mb-1">
                      <i class="ti ti-edit icon"></i>
                      <span>Edit Entry</span>
                    </a>
                  @endif
                @endif
              </div>
            </div>
            @endcan

            @if ($journalEntry->latestStatus->name == 'Draft')
              <!-- Action: Proceed "For Review" -->
              <div class="col-12">
                @if ($type === 'journal-entry' && isset($modelClass) && isset($model))
                  <form action="{{ route('portal.journal-entries.forReview', ['journal_entry' => $journalEntry, 'model' => $modelClass, 'id' => encrypt($model->code), 'submit_status' => 'For Review']) }}" method="POST">
                    @csrf
                    <div class="d-grid gap-2">
                      <button type="submit" class="btn btn-outline-info mb-1">
                        <i class="ti ti-eye icon"></i>
                        <span>For Review</span>
                      </button>
                    </div>
                  </form>
                @elseif ($type === 'manual-journal')
                  <form action="{{ route('portal.manual-journals.forReview', ['journal_entry' => $journalEntry, 'submit_status' => 'For Review']) }}" method="POST">
                    @csrf
                    <div class="d-grid gap-2">
                      <button type="submit" class="btn btn-outline-info mb-1">
                        <i class="ti ti-eye icon"></i>
                        <span>For Review</span>
                      </button>
                    </div>
                  </form>
                @elseif ($type === 'journal-entry-summary')
                  @if ($journalEntry->journable)
                    <form action="{{ route('portal.journal-entries.forReview', ['journal_entry' => $journalEntry, 'model' => encrypt(get_class($journalEntry->journable)), 'id' => encrypt($journalEntry->journable->code), 'submit_status' => 'For Review']) }}" method="POST">
                      @csrf
                      <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-outline-info mb-1">
                          <i class="ti ti-eye icon"></i>
                          <span>For Review</span>
                        </button>
                      </div>
                    </form>
                  @else
                    <form action="{{ route('portal.manual-journals.forReview', ['journal_entry' => $journalEntry, 'submit_status' => 'For Review']) }}" method="POST">
                      @csrf
                      <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-outline-info mb-1">
                          <i class="ti ti-eye icon"></i>
                          <span>For Review</span>
                        </button>
                      </div>
                    </form>
                  @endif
                @endif
              </div>
            @endif

          @endif
          @endcanany


          @php
            $canProceed = $journalEntry->allReviewersApproved();
          @endphp
          @if ($journalEntry->latestStatus->name == 'For Review')
            @can('review journal-entries')
            <!-- Action: Proceed "For Posting" -->
            <div class="col-12">
              @if ($type === 'journal-entry' && isset($modelClass) && isset($model))
                <form action="{{ route('portal.journal-entries.forPosting', ['journal_entry' => $journalEntry, 'model' => $modelClass, 'id' => encrypt($model->code), 'submit_status' => 'For Posting']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2"
                    data-bs-toggle="tooltip"
                    data-bs-placement="bottom"
                    title="{{ $canProceed
                        ? 'All required reviewers have approved. You may proceed.'
                        : 'You cannot proceed: All assigned reviewers must approve this entry before proceeding.'
                    }}">
                    <button
                      type="submit"
                      class="btn btn-outline-purple mb-1"
                      @disabled(!$canProceed)
                      >
                      <i class="ti ti-message-2-share icon"></i>
                      <span>For Posting</span>
                    </button>
                  </div>
                </form>
              @elseif ($type === 'manual-journal')
                <form action="{{ route('portal.manual-journals.forPosting', ['journal_entry' => $journalEntry, 'submit_status' => 'For Posting']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2"
                    data-bs-toggle="tooltip"
                    data-bs-placement="bottom"
                    title="{{ $canProceed
                        ? 'All required reviewers have approved. You may proceed.'
                        : 'You cannot proceed: All assigned reviewers must approve this entry before proceeding.'
                    }}">
                    <button
                      type="submit"
                      class="btn btn-outline-purple mb-1"
                      @disabled(!$canProceed)
                      >
                      <i class="ti ti-message-2-share icon"></i>
                      <span>For Posting</span>
                    </button>
                  </div>
                </form>
              @elseif ($type === 'journal-entry-summary')
                <form action="{{ route('portal.journal-entry-summaries.forPosting', ['journal_entry' => $journalEntry, 'submit_status' => 'For Posting']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2"
                    data-bs-toggle="tooltip"
                    data-bs-placement="bottom"
                    title="{{ $canProceed
                        ? 'All required reviewers have approved. You may proceed.'
                        : 'You cannot proceed: All assigned reviewers must approve this entry before proceeding.'
                    }}">
                    <button
                      type="submit"
                      class="btn btn-outline-purple mb-1"
                      @disabled(!$canProceed)
                      >
                      <i class="ti ti-message-2-share icon"></i>
                      <span>For Posting</span>
                    </button>
                  </div>
                </form>
              @endif
            </div>
            @endcan
          @endif
          @cannot('review journal-entries')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be reviewed.
                </div>
              </div>
            </div>
          @endcannot

          @can('approver journal-entries')
          @if ($journalEntry->latestStatus->name == 'For Posting')
            <!-- Action: Proceed "Post Entry" -->
            <div class="col-12">
              @if ($type === 'journal-entry' && isset($modelClass) && isset($model))
                <form action="{{ route('portal.journal-entries.posting', ['journal_entry' => $journalEntry, 'model' => $modelClass, 'id' => encrypt($model->code), 'submit_status' => 'Posting']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-success mb-1">
                      <i class="ti ti-check icon"></i>
                      <span>Post Entry</span>
                    </button>
                  </div>
                </form>
              @elseif ($type === 'manual-journal')
                <form action="{{ route('portal.manual-journals.posting', ['journal_entry' => $journalEntry, 'submit_status' => 'Posting']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-success mb-1">
                      <i class="ti ti-check icon"></i>
                      <span>Post Entry</span>
                    </button>
                  </div>
                </form>
              @elseif ($type === 'journal-entry-summary')
                <form action="{{ route('portal.journal-entry-summaries.posting', ['journal_entry' => $journalEntry, 'submit_status' => 'Posting']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-success mb-1">
                      <i class="ti ti-check icon"></i>
                      <span>Post Entry</span>
                    </button>
                  </div>
                </form>
              @endif
            </div>
            <div class="col-12">
              @if ($type === 'journal-entry' && isset($modelClass) && isset($model))
                <form action="{{ route('portal.journal-entries.revertStatus', ['journal_entry' => $journalEntry, 'model' => $modelClass, 'id' => encrypt($model->code), 'submit_status' => 'Revert']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-warning mb-1">
                      <i class="ti ti-restore icon"></i>
                      <span>Revert to For Review</span>
                    </button>
                  </div>
                  <span class="text-muted small">
                    {{-- Unposting this entry will revert to <b>"For Review"</b> status. --}}
                  </span>
                </form>
              @elseif ($type === 'manual-journal')
                <form action="{{ route('portal.manual-journals.revertStatus', ['journal_entry' => $journalEntry, 'submit_status' => 'Revert']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-warning mb-1">
                      <i class="ti ti-restore icon"></i>
                      <span>Revert to For Review</span>
                    </button>
                  </div>
                  <span class="text-muted small">
                    {{-- Unposting this entry will revert to <b>"For Review"</b> status. --}}
                  </span>
                </form>
              @elseif ($type === 'journal-entry-summary')
                <form action="{{ route('portal.journal-entry-summaries.revertStatus', ['journal_entry' => $journalEntry, 'submit_status' => 'Revert']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-warning mb-1">
                      <i class="ti ti-restore icon"></i>
                      <span>Revert to For Review</span>
                    </button>
                  </div>
                  <span class="text-muted small">
                    Unposting this entry will revert to <b>"For Review"</b> status.
                  </span>
                </form>
              @endif
            </div>
          @endif
          @endcan

          @cannot('approver journal-entries')
            @if ($journalEntry->latestStatus->name == 'For Posting')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be posted.
                </div>
              </div>
            </div>
            @endif
          @endcannot

          @can('approver journal-entries')
          @if ($journalEntry->latestStatus->name == 'Posted')
            <!-- Action: Proceed "Unpost Entry" -->
            <div class="col-12">
              @if ($type === 'journal-entry' && isset($modelClass) && isset($model))
                <form action="{{ route('portal.journal-entries.revertStatus', ['journal_entry' => $journalEntry, 'model' => $modelClass, 'id' => encrypt($model->code), 'submit_status' => 'Revert']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-warning mb-1">
                      <i class="ti ti-restore icon"></i>
                      <span>Unpost Entry</span>
                    </button>
                  </div>
                  <span class="text-muted small">
                    Unposting this entry will revert to <b>"For Review"</b> status.
                  </span>
                </form>
              @elseif ($type === 'manual-journal')
                <form action="{{ route('portal.manual-journals.revertStatus', ['journal_entry' => $journalEntry, 'submit_status' => 'Revert']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-warning mb-1">
                      <i class="ti ti-restore icon"></i>
                      <span>Unpost Entry</span>
                    </button>
                  </div>
                  <span class="text-muted small">
                    Unposting this entry will revert to <b>"For Review"</b> status.
                  </span>
                </form>
              @elseif ($type === 'journal-entry-summary')
                <form action="{{ route('portal.journal-entry-summaries.revertStatus', ['journal_entry' => $journalEntry, 'submit_status' => 'Revert']) }}" method="POST">
                  @csrf
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-warning mb-1">
                      <i class="ti ti-restore icon"></i>
                      <span>Unpost Entry</span>
                    </button>
                  </div>
                  <span class="text-muted small">
                    Unposting this entry will revert to <b>"For Review"</b> status.
                  </span>
                </form>
              @endif

            </div>
          @endif
          @endcan


        </div>
      </div>

      <!-- Posting Details -->
      @if ($journalEntry->latestStatus->name == 'Posted')
        <div class="card mb-3 border-0 shadow-sm">
          <div class="card-header">
            <h5 class="mb-0"><i class="ti ti-file-check me-2"></i>Posting Details</h5>
          </div>
          <div class="card-body">
            <p class="mb-1 fw-semibold">Posted by: <span class="text-primary">{{ $journalEntry->latestPostedStatus->creator->full_name }}</span></p>
            {{-- <p class="text-muted small mb-0">Date Posted: <strong>{{ date('F d Y',strtotime($journalEntry->latestPostedStatus->created_at)) }}</strong></p> --}}
            <div class="alert alert-success mt-3 mb-0 py-2">
              <i class="ti ti-checks me-1"></i> This entry has been successfully posted to the ledger.
            </div>
          </div>
        </div>
      @endif


      <!-- Review Details -->
      {{-- @if (
        $journalEntry->latestStatus->name == 'For Posting' ||
        $journalEntry->latestStatus->name == 'Posted'
        )
        <div class="card mb-3 border-0 shadow-sm">
          <div class="card-header">
            <h5 class="mb-0"><i class="ti ti-user-check me-2"></i>Reviewed By</h5>
          </div>
          <div class="card-body">
            <p class="mb-1 fw-semibold">{{ $journalEntry->latestForPostingStatus->creator->full_name }}</p>
            <p class="text-muted small mb-0">
              Reviewed on <strong>{{ date('F d Y', strtotime($journalEntry->latestForPostingStatus->created_at)) }}</strong>
            </p>
            <span class="badge bg-info mt-2">For Posting</span>
          </div>
        </div>
      @endif --}}


      @if ($journalEntry->latestStatus->name != 'Draft')
        <!-- Review Notes -->
        @livewire('core.review.reviewer-list',[
          'reviewableType' => get_class($journalEntry),
          'reviewableId' => $journalEntry->id,
          'organizationId' => $journalEntry->organization_id,
          'enableCreate' => $journalEntry->latestStatus->name != 'For Review' ? false : true
        ])
      @endif

      @include('_partials.multiple-uploads', [
        'folder' => 'Core',
        'model' => $journalEntry,
        'breadcrumbs' => $breadcrumbs
      ])

      <!-- Attach Category -->
      @livewire('core.category.attach-card', [
        'module' => $journalEntry,
        'isEditable' => !$journalEntry->journable ? true : false
      ])

      <!-- Document Activity -->
      @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Journal Entry'])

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

@section('modals')
  @livewire('core.review.review-form', [
    'reviewableType' => get_class($journalEntry),
    'reviewableId' => $journalEntry->code,
    'organizationId' => $journalEntry->organization_id
  ])
@endsection



@section('vendor-scripts')
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')

@endsection
