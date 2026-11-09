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
        'can_for_posting' => true,
        'can_post' => true,
        'can_unpost' => true,
      ])
    </div>
    {{-- @canany(['export journal-entries']) --}}
    <div class="dropdown me-2 ps-2">
      <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
        <i class="ti ti-file-export me-2 icon"></i> Export
      </button>
      <div class="dropdown-menu dropdown-menu-end">
        <a class="dropdown-item" href="#" data-bs-target="#entity-export" data-bs-toggle="modal">
          <i class="ti ti-file-type-xls icon me-2"></i> Excel
        </a>
        {{-- <a class="dropdown-item" href="#" data-bs-target="#entity-export-pdf" data-bs-toggle="modal">
          <i class="ti ti-file-type-pdf icon me-2"></i> PDF
        </a> --}}
      </div>
    </div>
    {{-- @endcanany --}}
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

    <!-- Summary Widgets -->
    <h2 class="text-primary">
      Pending Journal Entry
    </h2>
    @widget('reports.journal_entry.pending_journal_entry_widget', [
      'start' => $startDate,
      'end' => $endDate,
      'search' => request()->get('search', null),
      'status' => request()->get('status', null)
    ])

    <hr>

    <h2 class="text-primary mb-2">
      Journal Entry Documents
    </h2>

    @widget('reports.journal_entry.journal_entry_summary_list_widget', [
      'start' => $startDate,
      'end' => $endDate,
      'search' => request()->get('search', null),
      'status' => request()->get('status', null)
    ])

    <hr>

    <!-- Tab Filters -->
    <div class="tabs-menu">
      <a href="{{ route('portal.journal-entry-summaries.index', array_merge(request()->all(), ['status' => 'all'])) }}"
        class="tab-button {{ $status_filter === 'all' ? 'active' : '' }}">
        All
      </a>
      <a href="{{ route('portal.journal-entry-summaries.index', array_merge(request()->all(), ['status' => 'Draft'])) }}"
        class="tab-button {{ $status_filter === 'Draft' ? 'active' : '' }}">
        Draft
        <span class="badge badge-pill badge-link bg-primary ms-2">
          {{ $statusCounts['Draft'] }}
        </span>
      </a>
      <a href="{{ route('portal.journal-entry-summaries.index', array_merge(request()->all(), ['status' => 'For Review'])) }}"
        class="tab-button {{ $status_filter === 'For Review' ? 'active' : '' }}">
        For Review
        <span class="badge badge-pill badge-link bg-primary ms-2">
          {{ $statusCounts['For Review'] }}
        </span>
      </a>
      <a href="{{ route('portal.journal-entry-summaries.index', array_merge(request()->all(), ['status' => 'For Posting'])) }}"
        class="tab-button {{ $status_filter === 'For Posting' ? 'active' : '' }}">
        For Posting
        <span class="badge badge-pill badge-link bg-primary ms-2">
          {{ $statusCounts['For Posting'] }}
        </span>
      </a>
      <a href="{{ route('portal.journal-entry-summaries.index', array_merge(request()->all(), ['status' => 'Posted'])) }}"
        class="tab-button {{ $status_filter === 'Posted' ? 'active' : '' }}">
        Posted
        <span class="badge badge-pill badge-link bg-primary ms-2">
          {{ $statusCounts['Posted'] }}
        </span>
      </a>
    </div>

    <!-- Main Content Row -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="ti ti-list-details me-1"></i>Journal Entry Summary List</h4>
        <div class="d-flex align-items-center">
          <a href="{{ route('portal.journal-entry-summaries.archives', array_merge(request()->all())) }}"
            id="archive-btn"
            class="btn btn-outline-primary ms-2"
            data-bs-toggle="tooltip"
            data-bs-placement="bottom"
            title="Archived"
            >
            <i class="ti ti-archive icon mx-0"></i>
          </a>
        </div>
      </div>

      <div class="card-body">
        <div class="row">
          <div class="col-12">
            @include('reports.accounting.journal-entry-summary._view-toggle')
            @include('reports.accounting.journal-entry-summary.cards')
            @include('reports.accounting.journal-entry-summary.journal-flat-grid')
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
        'Progress Billing Invoice' => 'Progress Billing Invoice',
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
  {{-- @include('_partials.modals.export', ['url' => route('portal.journal-entry-summaries.export',array_merge(request()->all()))]) --}}

  <div class="modal fade" id="entity-export" tabindex="-1" aria-labelledby="exportExcelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="{{ route('portal.journal-entry-summaries.export', array_merge(request()->all())) }}" class="modal-content" enctype="multipart/form-data">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title" id="exportExcelModalLabel">Export Report to Excel</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label required">File Name</label>
            <div class="input-group custom-file-button">
              <input type="text" name="file_name" id="file_name" class="form-control" required>
            </div>
          </div>

          {{-- <div class="mb-3">
            <label class="form-check form-switch">
              <input
                class="form-check-input"
                type="checkbox"
                name="include_coa_breakdowns"
              >
              <span class="form-check-label">Include Chart of Account Breakdowns?</span>
            </label>
            <small class="form-text text-muted d-block mt-1">
              <i class="ti ti-info-circle me-1"></i>
              Optional: Check to include detailed Chart of Account breakdowns in the export report.
            </small>
          </div> --}}

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-file-type-xml me-1"></i> Export Excel
          </button>
        </div>
      </form>
    </div>
  </div>



  @include('_partials.modals.batch-delete', ['url' => route('portal.journal-entry-summaries.batchDelete')])
  <x-modal.bulk-action id="batch-post" bulkids="bulkids" color="success" icon="ti ti-check"
  message="Do you really want to post the selected entries?" button="Post">
    <form id="bulk-batch-form" action="{{ route('portal.journal-entry-summaries.batchPost', array_merge(request()->all())) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>

  <x-modal.bulk-action id="batch-unpost" bulkids="bulkids" color="danger" icon="ti ti-restore"
  message="Do you really want to unpost the selected entries?" button="Unpost">
    <form id="bulk-batch-form" action="{{ route('portal.journal-entry-summaries.batchUnpost', array_merge(request()->all())) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>

  <x-modal.bulk-action id="batch-for-posting" bulkids="bulkids" color="primary" icon="ti ti-message-2-share"
  message="Do you really want to for posting the selected entries?" button="For Posting">
    <form id="bulk-batch-form" action="{{ route('portal.journal-entry-summaries.batchForPosting', array_merge(request()->all())) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>
@endsection

@section('page-scripts')
  @include('_partials.je-cards-select-bridge')
  @include('_partials.modals.batch-delete-js')
  @include('_partials.modals.delete-js')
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
