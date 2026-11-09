@extends('_layouts.'.userside()) 

@section('title', 'Journal Entry Summary List')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
<style>
    .alert-container .alert {
        width: 448px;
    }
    .tabs-menu {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 0;
    }
    .tab-button {
        padding: 0.75rem 1.5rem;
        background: none;
        border: none;
        cursor: pointer;
        font-weight: 500;
        color: #6c757d;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        position: relative;
        bottom: -2px;
    }
    .tab-button:hover {
        color: #495057;
    }
    .tab-button.active {
        color: #0d6efd;
        border-bottom-color: #0d6efd;
    }
    .filter-row {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
        align-items: flex-end;
    }
    .filter-group {
        flex: 1;
        min-width: 200px;
    }
    .filter-group label {
        display: block;
        font-weight: 500;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
    }
    .text-primary-dark {
        color: #153265;
    }
</style>
@include('reports.accounting.journal-entry-summary._flat-grid-styles')
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
    @php
      $hasFilters = collect([
          $search_filter,
          $status_filter !== 'all' ? $status_filter : null,
          $module_filter,
      ])->filter()->count() > 0;
    @endphp
    <div class="me-2">
      @include('_partials.drop-actions-journaling', [
        'can_delete' => false,
        'can_restore' => true,
      ])
    </div>
    <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }} m-2"
        data-bs-toggle="offcanvas"
        href="#filtercanvas"
        role="button"
        aria-controls="filtercanvas">
        <i class="ti ti-filter icon mx-0"></i>
    </a>

</div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
        @include('_partials.alert-filter', [
            'allowedQueryParams' => [
                ['display' => 'Search', 'paramName' => 'search'],
                ['display' => 'Module / Source', 'paramName' => 'module'],
                ['display' => 'Category', 'paramName' => 'categories'],
            ],
            'valueLabels' => [
                'module' => [
                    'Sales Invoice' => 'Sales Invoice',
                    'Service Invoice' => 'Service Billing',
                    'Progress Billing Invoice' => 'Progress Billing Invoice',
                    'AcknowledgementReceipt' => 'Acknowledgement Receipt',
                    'OtherInflowPeriod' => 'Other Inflow',
                    'PaymentRequest' => 'Payment Request',
                    'CashVoucher' => 'Cash Voucher',
                    'CheckVoucher' => 'Check Voucher',
                    'PettyCashVoucher' => 'Petty Cash Voucher',
                    'Telex Voucher' => 'Telex Voucher',
                    'Voucher' => 'Disbursement Voucher',
                    'BudgetAllocationPeriod' => 'Budget Allocation',
                    'BankTransaction' => 'Bank Transaction',
                    'ManualJournal' => 'Manual Journal',
                ],
                'categories' => $categoryLabels ?? [],
            ],
        ])
    </div>

    <!-- Main Content Row -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="ti ti-list-details me-1"></i> Journal Entry Summary List</h4>
      </div>

      <div class="card-body">
        <div class="row">
          <div class="col-12">
            @include('reports.accounting.journal-entry-summary._view-toggle')
            @include('reports.accounting.journal-entry-summary.cards', ['isArchive' => true])
            @include('reports.accounting.journal-entry-summary.journal-flat-grid', ['isArchive' => true])
          </div>
        </div>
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
  @livewire('reports.filter-components.status-select', [
      'label_name' => 'Module / Source',
      'name' => 'module',
      'options' => [
        '' => 'All Modules',
        // Inflow
        'Sales Invoice' => 'Sales Invoice',
        'Service Invoice' => 'Service Billing',
        'Progress Billing Invoice' => 'Progress Service Invoice',
        // 'Invoice' => 'Invoice',
        'AcknowledgementReceipt' => 'Acknowledgement Receipt',
        'OtherInflowPeriod' => 'Other Inflow',
        // Outflow
        'PaymentRequest' => 'Payment Request',
        'CashVoucher' => 'Cash Voucher',
        'CheckVoucher' => 'Check Voucher',
        'PettyCashVoucher' => 'Petty Cash Voucher',
        'Telex Voucher' => 'Telex Voucher',
        'Voucher' => 'Disbursement Voucher',
        'BudgetAllocationPeriod' => "Budget Allocation",
        // Banking
        'BankTransaction' => 'Bank Transaction',
        'ManualJournal' => 'Manual Journal'
      ]
  ])
  @livewire('reports.filter-components.category-filter')
@endpush

@section('offcanvas')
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

@section('modals')
  <x-modal.bulk-action id="batch-restore" bulkids="bulkids" color="primary" icon="ti ti-restore"
  message="Do you really want to restore the selected entries?" button="Restore">
    <form id="bulk-batch-form" action="{{ route('portal.journal-entry-summaries.batchRestore', array_merge(request()->all())) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>

@endsection

@section('page-scripts')
  @include('_partials.checkbox-js')
  @include('_partials.je-cards-select-bridge')
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/moment/min/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('.daterange').daterangepicker({
            locale: {
                format: 'MM/DD/YYYY'
            }
        });
    });
</script>
@endpush
