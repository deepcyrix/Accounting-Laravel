@extends('_layouts.portal')

@section('title', 'General Ledger - Account Profile')

@section('vendor-styles')
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
  <link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
  <link href="{{asset('css/tabler-vendors.min.css')}}" rel="stylesheet"/>
  @include('_partials.tables.styles.header-dark')
@endsection

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('reports.aging-report.ar-layout')
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }

  .account-header {
    margin-bottom: 1rem;
  }
  .badge-account-type {
    font-size: .8rem;
    text-transform: uppercase;
  }
  .balance-summary {
    /* background: #f8f9fa; */
    border-radius: .5rem;
    padding: 1rem;
  }
  .balance-summary h4 {
    margin: 0;
  }
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      <div class="dropdown ps-2">
        <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-file-export me-2 icon"></i> Export
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <a class="dropdown-item cursor-pointer" data-bs-target="#entity-export" data-bs-toggle="modal">
            <i class="ti ti-file-type-xls icon me-2"></i> Excel
          </a>
          {{-- <a class="dropdown-item" href="{{ route('portal.arc-reports.generatePdf', request()->all()) }}" target="_blank">
            <i class="ti ti-file-type-pdf icon me-2"></i> PDF
          </a> --}}
        </div>
      </div>
    </div>
  </div>
  <div class="alert-container p-0" id="alert-con" >
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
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
              <h3 class="fw-bold mb-0" title="{{ $account->label_name }}">{{ \Illuminate\Support\Str::limit($account->label_name, 50) }}</h3>
              <div class="text-muted small">
                <span class="badge bg-primary badge-account-type me-2" title="{{ $account->rootParent()->label_name }}">{{ \Illuminate\Support\Str::limit($account->rootParent()->label_name, 50) }}</span><br>
                <span class="fw-bold">
                  Account Code: <b class="text-primary">{{ $account->display_code }}</b>
                </span><br>
                <span class="fw-bold">
                  @php
                    $path = $account->ancestors->pluck('label_name')->map(fn ($name) => \Illuminate\Support\Str::limit($name, 50))->implode(' > ');
                    $fullPath = $account->ancestors->pluck('label_name')->implode(' > ');
                  @endphp
                  Account Group:  @if($path) <div class="text-muted small" title="{{ $fullPath }}">{{ $path }}</div> @endif
                </span>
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
      <div class="card balance-summary mb-3">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h4 class="mb-1">Period: {{ date('F Y', strtotime($startDate)) }}</h4>
            <div class="text-muted small">Beginning Balance: {{ moneyFormat(value: $openingBalance, isDecimal: true) }}</div>
          </div>
          <div class="text-end">
            <div><strong>Ending Balance:</strong> <span class="text-success fw-bold">{{ moneyFormat(value: $endingBalance, isDecimal:true) }}</span></div>
            <div class="small text-muted">As of {{ date('F d, Y', strtotime($endDate)) }}</div>
          </div>
        </div>
      </div>

      <!-- Ledger Entries Table -->
      <!-- Real Deal! -->
      <div class="card">
        <div class="table-responsive">
          <table class="table card-table table-bordered table-responsive table-hover table-vcenter text-nowrap">
            <thead class="thead-dark text-center">
              <tr>
                <th class="dtheader" style="width: 80px;">Date</th>
                <th class="dtheader">JEID</th>
                <th class="dtheader">Source Document</th>
                <th class="dtheader">Description</th>
                <th class="dtheader text-end">Debit</th>
                <th class="dtheader text-end">Credit</th>
                <th class="dtheader text-end">Running Balance</th>
              </tr>
            </thead>
            <tbody>
              @php
                $running = $openingBalance;
              @endphp
              <!-- This came from JournalEntryLine Model -->
              @forelse ($entries as $line)
                @if (isset($line->is_opening))
                  <tr>
                    <td class="text-center">{{ $line->date }}</td>
                    <td>Beginning Balance</td>
                    <td>—</td>
                    <td>{{ $line->description }}</td>

                    <td class="text-end">{{ $line->debit ? format2Dec($line->debit) : '—' }}</td>
                    <td class="text-end">{{ $line->credit ? format2Dec($line->credit) : '—' }}</td>

                    <td class="text-end fw-bold">{{ moneyFormat(value: $running, isDecimal: true) }}</td>
                  </tr>
                  @continue
                @endif

                @php
                  $running += ($line->debit - $line->credit);
                @endphp

                <!-- Handle Auto-Generated Retained Earnings Entries -->
                @if (isset($line->is_auto_generated) && $line->is_auto_generated)
                  <tr style="background-color: #f0f8ff; border-left: 3px solid #4a90e2;">
                    <!-- Date -->
                    <td>
                      <span class="badge bg-info">{{ $line->date }}</span>
                    </td>
                    <!-- JEID -->
                    <td class="text-start">
                      <span class="badge bg-warning">Auto-Generated</span>
                    </td>
                    <!-- Source Document -->
                    <td class="text-start">
                      <span class="text-muted">{{ $line->source ?? 'End of Period' }}</span>
                    </td>
                    <!-- Description -->
                    <td>
                      <strong>{{ $line->description }}</strong>
                      <br><small class="text-muted">Reference: {{ $line->reference ?? 'N/A' }}</small>
                    </td>
                    <!-- Debit -->
                    <td class="text-end">
                      {{ $line->debit ? format2Dec($line->debit) : '—' }}
                    </td>
                    <!-- Credit -->
                    <td class="text-end">
                      {{ $line->credit ? format2Dec($line->credit) : '—' }}
                    </td>
                    <!-- Running Balance -->
                    <td class="text-end">
                      <strong>{{ moneyFormat(value: $running, isDecimal:true) }}</strong>
                    </td>
                  </tr>
                @else
                  <!-- Regular Journal Entry -->
                  <tr>
                    <!-- Date -->
                    <td>
                      {{ date('M d Y', strtotime($line->journalEntry->journal_date)) }}
                    </td>
                    <!-- JEID -->
                    <td class="text-start">
                      <a
                        href="{{ $line->journalEntry->route_jeid_link }}"
                        target="_blank"
                        >
                        {{ $line->journalEntry->code }}
                      </a>
                    </td>
                    <!-- Source Document -->
                    <td class="text-start">
                      @if ($line->journalEntry->journable)
                        <a href="{{ $line->journalEntry->journable->route_link }}" target="_blank">
                          {{ $line->journalEntry->journable?->code }}
                        </a>
                      @else
                        <span class="text-danger fs-4">
                          <i class="ti ti-alert-triangle text-danger"></i>
                          Source Document is Missing
                        </span>
                      @endif
                      
                    </td>
                    <!-- Description -->
                    <td>
                      {!! nl2br($line->journalEntry->description) !!}
                    </td>
                    <!-- Debit -->
                    <td class="text-end">
                      {{ format2Dec($line->debit) }}
                    </td>
                    <!-- Credit -->
                    <td class="text-end">
                      {{ format2Dec($line->credit) }}
                    </td>
                    <!-- Running Balance -->
                    <td class="text-end">
                      {{ moneyFormat(value: $running, isDecimal:true) }}
                    </td>
                  </tr>
                @endif
              @empty
                <tr>
                  <td colspan="10">
                    @include('_partials.empty-state')
                  </td>
                </tr>
              @endforelse
            </tbody>
            <tfoot id="ar-detailed" class="ar-totals-footer text-end fw-bold">
              <td colspan="4">Totals</td>
              <!-- Debit -->
              <td class="ar-total">
                @php
                  $openingDebit = $openingBalance > 0 ? $openingBalance : 0;
                  $periodDebit = $entries->filter(fn($e) => !isset($e->is_opening))->sum('debit');
                  $totalDebit = $openingDebit + $periodDebit;
                @endphp
                {{ format2Dec($totalDebit) }}
              </td>
              <!-- Credit -->
              <td class="ar-total">
                @php
                  $openingCredit = $openingBalance < 0 ? abs($openingBalance) : 0;
                  $periodCredit = $entries->filter(fn($e) => !isset($e->is_opening))->sum('credit');
                  $totalCredit = $openingCredit + $periodCredit;
                @endphp
                {{ format2Dec($totalCredit) }}
              </td>
              <!-- Balance -->
              <td class="ar-total">
                {{ moneyFormat(value: $endingBalance, isDecimal:true) }}
              </td>
            </tfoot>
          </table>
        </div>
      </div>

      <!-- Notes -->
      <div class="alert alert-info small mt-3">
        <i class="ti ti-info-circle"></i>
        This General Ledger shows all journal entries posted to this account for the selected period, including beginning balance, receipts, disbursements, and adjustments.
      </div>

      @if ($isRetainedEarningsAccount ?? false)
        <div class="alert alert-primary small mt-2">
          <i class="ti ti-stars"></i>
          <strong>Auto-Generated Entries:</strong> This Retained Earnings account includes automatically calculated year-end entries (shown in blue) that transfer the annual net profit or loss to this account. These entries are computed from Sales and Expense accounts and are generated at December 31 of each year.
        </div>
      @endif

    </div>
  </div>
</div>
@endsection

@push('report-filters')
  @livewire('reports.filter-components.search-input')
  @livewire('reports.filter-components.period-range-select', [
    'name' => 'period_range',
    'ranges' => [
      'This Month'  => ["moment().startOf('month')", "moment().endOf('month')"],
      'Last Month'  => [
        "moment().subtract(1, 'month').startOf('month')",
        "moment().subtract(1, 'month').endOf('month')"
      ],
      'This Quarter' => ["moment().startOf('quarter')", "moment().endOf('quarter')"],
      'Last Quarter' => [
        "moment().subtract(1, 'quarter').startOf('quarter')",
        "moment().subtract(1, 'quarter').endOf('quarter')"
      ],
      'This Year' => ["moment().startOf('year')", "moment().endOf('year')"],
      'Last Year' => [
        "moment().subtract(1, 'year').startOf('year')",
        "moment().subtract(1, 'year').endOf('year')"
      ]
    ],
    'period' => 'Yearly'
  ])
  @livewire('reports.filter-components.category-filter', [
    'isDisablingChild' => true
  ])
@endpush

@section('modals')

  @include('_partials.modals.export', [
      'url' => route('portal.chart-accounts.export', array_merge([
        'chart_account' => encrypt($account->code),
      ], request()->all()))
  ])
  {{-- @include('_partials.modals.export', ['url' => route(userside(). '.chart-accounts.export',[array_merge(request()->all())])]) --}}
  <div class="offcanvas offcanvas-end" id="filtercanvas" tabindex="-1">
    <div class="offcanvas-header">
      <h2 class="offcanvas-title">Filter</h2>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
      <form action="{{ url()->current() }}" method="GET">
        @csrf

        <!-- Filter slots (from pushed filters) -->
        @stack('report-filters')

        <div class="offcanvas-footer border-top mt-3 pt-2">
          <button class="btn btn-outline-secondary" type="reset" data-bs-dismiss="offcanvas">
            Dismiss
          </button>
          <button class="btn btn-primary float-end" type="submit" data-bs-dismiss="offcanvas">
            Generate
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('vendor-scripts')
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
  <script src="{{ asset('libs/litepicker/dist/litepicker.js') }}"></script>
@endsection
