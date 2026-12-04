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
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $journalEntry])
        </div>
      </div>


      <div class="card border-0 mb-3">
        <div id="form-printable" class="card-body">
          @include('_partials.displays.org-info', ['organization' => $organization])
          <!-- Document Header -->
          <section class="mb-3 card-body">
            <div class="row mb-3 card-body">
              <div class="col-md-6">
                <h3 class="card-title mb-1">Journal Entry:
                  <span class="text-primary">{{ $journalEntry->code }}</span>
                </h3>
                @if ($type === 'journal-entry' && isset($modelClass) && isset($model))
                  <small class="text-muted">
                    Linked Document:
                    <strong><a href="{{ $model->route_link }}" target="_blank">#{{ $model->code }}</a></strong> •
                    Created on <strong>{{ date('F d Y', strtotime($model->created_at)) }}</strong>
                  </small>
                @elseif ($type === 'journal-entry-summary' && $journalEntry->journable)
                  <small class="text-muted">
                    Linked Document:
                    <strong><a href="{{ $journalEntry->journable->route_link }}" target="_blank">#{{ $journalEntry->journable->code }}</a></strong> •
                    Created on <strong>{{ date('F d Y', strtotime($journalEntry->journable->created_at)) }}</strong>
                  </small>
                @endif
              </div>

              <div class="col-md-3">
                <!-- Blank -->
              </div>
              <div class="col-md-3">
                <h3 class="card-title mb-1">Project:
                  <a href="{{ route('portal.projects.show', encrypt($journalEntry->project?->code)) }}"
                    target="_blank"
                    >
                    <i class="ti ti-external-link text-primary"></i>
                    <span class="text-primary">{{ $journalEntry->project?->name }}</span>
                  </a>
                </h3>
              </div>
            </div>
          </section>

          <!-- Journal Entry Summary -->
          <section>
            <div class="row mb-3 card-body">
              <div class="col-md-6">
                <label class="form-label summary-label">Description</label>
                <div class="mb-0">{!! nl2br($journalEntry->description) !!}</div>
              </div>
              <div class="col-md-3">
                <!-- Blank -->
              </div>
              <div class="col-md-3">
                <label class="form-label summary-label"> Posting Date</label>
                <b class="mb-0 text-muted">
                  {{ date('F d Y', strtotime($journalEntry->journal_date)) }}
                </b>
              </div>
            </div>
          </section>

          <!-- Tax & VAT Information -->
          @if ($journalEntry->vat_category || $journalEntry->deductibility || $journalEntry->tax_date || $journalEntry->supporting_document || $journalEntry->vat_quarter_filled || $journalEntry->itr_quarter || $journalEntry->ewt_quarter || $journalEntry->si_or_number)
          <section>
            <div class="card border-0 shadow-sm mb-3 bg-light-subtle">
              <div class="card-header bg-white border-bottom-0 d-flex align-items-center gap-2 py-2">
                <i class="ti ti-file-invoice text-primary fs-4"></i>
                <span class="fs-5 fw-semibold text-primary">Tax & VAT Information</span>
              </div>
              <div class="card-body pt-3 pb-2">
                <div class="row g-3">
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
                    <div class="col-md-6">
                      <div class="row mb-3">
                        <div class="col-6">
                          <label class="form-label summary-label"><i class="ti ti-receipt-tax me-1 text-info"></i> VAT Category</label>
                          <div class="mb-0 text-muted">
                            {{ $journalEntry->vat_category ? str_replace('_', ' ', ucwords($journalEntry->vat_category, '_')) : '—' }}
                          </div>
                        </div>
                        <div class="col-6">
                          <label class="form-label summary-label"><i class="ti ti-percentage me-1 text-info"></i> Deductibility</label>
                          <div class="mb-0 text-muted">
                            {{ $journalEntry->deductibility ? str_replace('_', ' ', ucwords($journalEntry->deductibility, '_')) : '—' }}
                          </div>
                        </div>
                      </div>
                      <div class="row mb-3">
                        <div class="col-6">
                          <label class="form-label summary-label"><i class="ti ti-receipt-tax me-1 text-info"></i> Receipt Date</label>
                          <div class="mb-0 text-muted">
                            {{ $journalEntry->receipt_date ? date('F d Y', strtotime($journalEntry->receipt_date)) : '—' }}
                          </div>
                        </div>
                        <div class="col-6">
                          <label class="form-label summary-label"><i class="ti ti-percentage me-1 text-info"></i> Expense Type</label>
                          <div class="mb-0 text-muted">
                            {{ $journalEntry->expense_type ? str_replace('_', ' ', ucwords($journalEntry->expense_type, '_')) : '—' }}
                          </div>
                        </div>
                      </div>
                      <div class="row mb-3">
                        <div class="col-6">
                          <label class="form-label summary-label"><i class="ti ti-file-invoice me-1 text-info"></i> SI/OR Number</label>
                          <div class="mb-0 text-muted">
                            {{ $journalEntry->si_or_number ?: '—' }}
                          </div>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-12 mb-2">
                          <label class="form-label summary-label"><i class="ti ti-file-description me-1 text-info"></i> Remarks</label>
                          <div class="mb-0 text-muted border rounded p-2 bg-white" style="max-height: 100px; overflow-y: auto;">
                            @if ($journalEntry->remarks)
                              {!! nl2br($journalEntry->remarks) !!}
                            @else
                              —
                            @endif
                          </div>
                        </div>
                        <div class="col-12">
                          <label class="form-label summary-label"><i class="ti ti-file-description me-1 text-info"></i> Supporting Document</label>
                          <div class="mb-0 text-muted border rounded p-2 bg-white" style="max-height: 100px; overflow-y: auto;">
                            @if ($journalEntry->supporting_document)
                              {!! nl2br($journalEntry->supporting_document) !!}
                            @else
                              —
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                  @endif
                  
                  @if (
                    $model instanceof \App\Models\Inflows\Invoice || 
                    $model instanceof \App\Models\Inflows\AcknowledgementReceipt ||
                    $model instanceof \App\Models\Inflows\OtherInflow
                  )
                  <div class="col-md-6">
                    <div class="row mb-2">
                      <div class="col-12">
                        <label class="form-label summary-label"><i class="ti ti-file-description me-1 text-info"></i> Government Number</label>
                        <div class="mb-0 text-muted border rounded p-2 bg-white" style="max-height: 100px; overflow-y: auto;">
                          @if ($journalEntry->government_number)
                            {!! nl2br($journalEntry->government_number) !!}
                          @else
                            —
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-12">
                      <label class="form-label summary-label"><i class="ti ti-file-description me-1 text-info"></i> Remarks</label>
                      <div class="mb-0 text-muted border rounded p-2 bg-white" style="max-height: 100px; overflow-y: auto;">
                        @if ($journalEntry->remarks)
                          {!! nl2br($journalEntry->remarks) !!}
                        @else
                          —
                        @endif
                      </div>
                    </div>

                    <div class="row mb-2">
                      <div class="col-12">
                        <label class="form-label summary-label"><i class="ti ti-file-description me-1 text-info"></i> Supporting Document</label>
                        <div class="mb-0 text-muted border rounded p-2 bg-white" style="max-height: 100px; overflow-y: auto;">
                          @if ($journalEntry->supporting_document)
                            {!! nl2br($journalEntry->supporting_document) !!}
                          @else
                            —
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                  @endif
                  <div class="col-md-6">
                    <div class="row mb-2">
                      <div class="col-6">
                        <label class="form-label summary-label"><i class="ti ti-calendar-event me-1 text-info"></i> Tax Date</label>
                        <div class="mb-0 text-muted">
                          {{ $journalEntry->tax_date ? date('F d Y', strtotime($journalEntry->tax_date)) : '—' }}
                        </div>
                      </div>
                    </div>
                    <div class="row mb-2">
                      <div class="col-6">
                        <label class="form-label summary-label"><i class="ti ti-calendar-stats me-1 text-info"></i> VAT Quarter Filed</label>
                        <div class="mb-0 text-muted">
                          {{ $journalEntry->vat_quarter_filled ? strtoupper($journalEntry->vat_quarter_filled) : '—' }}
                        </div>
                      </div>
                      <div class="col-6">
                        <label class="form-label summary-label"><i class="ti ti-calendar-stats me-1 text-info"></i> ITR Quarter</label>
                        <div class="mb-0 text-muted">
                          {{ $journalEntry->itr_quarter ? strtoupper($journalEntry->itr_quarter) : '—' }}
                        </div>
                      </div>
                    </div>
                    <div class="row mb-2">
                      <div class="col-6">
                        <label class="form-label summary-label"><i class="ti ti-calendar-stats me-1 text-info"></i> EWT Quarter</label>
                        <div class="mb-0 text-muted">
                          {{ $journalEntry->ewt_quarter ? strtoupper($journalEntry->ewt_quarter) : '—' }}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          @endif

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
                      @if ($hasCustomer)
                        <th class="dtheader">Customer</th>
                      @endif
                      @if ($hasVendor)
                        <th class="dtheader">Vendor</th>
                      @endif
                      <th class="dtheader text-end">Debit</th>
                      <th class="dtheader text-end">Credit</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($journalEntry->lines as $item)
                      <tr>
                        <!-- # -->
                        <td>
                          {{ $loop->iteration }}
                        </td>
                        <!-- Account -->
                        <td>
                          @if($item->chartOfAccount)
                            @if($item->chartOfAccount->trashed())
                              <span
                                class="text-danger"
                                data-bs-toggle="tooltip"
                                title="This account has been archived"
                              >
                                {{ \Illuminate\Support\Str::limit($item->chartOfAccount->label_name, 50) }} (Deleted)
                              </span>
                            @else
                              <span title="{{ $item->chartOfAccount->label_name }}">{{ \Illuminate\Support\Str::limit($item->chartOfAccount->label_name, 50) }}</span>
                            @endif
                          @else
                            <span class="text-muted">No account</span>
                          @endif
                        </td>
                        <!-- Customer/Vendor -->
                        @if ($hasCustomer || $hasVendor)
                          <td>
                            @if ($hasCustomer)
                              {{ isset($item->customer) ? $item->customer->entry : '-' }}
                            @endif
                            @if ($hasVendor)
                              {{ isset($item->vendor) ? $item->vendor->entry : '-' }}
                            @endif
                          </td>
                        @endif
                        <!-- Debit -->
                        <td class="text-end">
                          {{ $item->debit != 0 ? format2Dec($item->debit) : '' }}
                        </td>
                        <!-- Credit -->
                        <td class="text-end">
                          {{ $item->credit != 0 ? format2Dec($item->credit) : '' }}
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                  <tfoot class="table-light">
                    <tr>
                      @if ($hasCustomer || $hasVendor)
                        <td colspan="3" class="text-end summary-label">Total:</td>
                      @else
                        <td colspan="2" class="text-end summary-label">Total:</td>
                      @endif
                      <td class="text-end summary-label">
                        {{ format2Dec($journalEntry->debit_amount) }}
                      </td>
                      <td class="text-end summary-label">
                        {{ format2Dec($journalEntry->credit_amount) }}
                      </td>
                    </tr>
                  </tfoot>
                </table>
              </div>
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
