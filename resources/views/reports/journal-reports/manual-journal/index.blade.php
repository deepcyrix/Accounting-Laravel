@extends('_layouts.'.userside())

@section('title', 'Manual Journal')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
@include('reports.accounting.journal-entry-summary._flat-grid-styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css">
<style>
	.alert-container .alert{
		width: 448px;
	}
  .text-primary-dark { color: #153265; }
  .text-primary-light { color: #5ab6f0; }
  .project-label {
    color: #15598f !important;
  }
  th.project-label {
    text-align: left;
    background-color: #e3effb !important;
    text-transform: none !important;
    color: #15598f !important;
    border-bottom: 2px double var(--tblr-primary);
  }
  #select-project .select2-selection,
  #select-view .select2-selection {
    border-top-left-radius: 0 !important;
    border-bottom-left-radius: 0 !important;
  }
  .w-sel-view {width: 290px}
  .w-sel-bank {width: 235px}
  .sel-project {width: 300px}
  .range-date {width: 240px}
  .w-sel-view-allp {width: 180px}
  .w-sel-view-pp {width: 150px}
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
  @php
    $hasFilters = collect([
        request()->has('start_year'),
        request()->has('range'),
    ])->contains(true);
  @endphp
  <div class="me-2">
    @include('_partials.drop-actions-journaling', [
      'can_delete' => true,
      'can_for_posting' => true,
      'can_post' => true,
      'can_unpost' => true,
    ])
  </div>
  @canany(['export general-ledger-summaries'])
  <div class="dropdown ps-2">
    <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
      <i class="ti ti-file-export me-2 icon"></i> Export
    </button>
    <div class="dropdown-menu dropdown-menu-end">
      <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
        <i class="ti ti-file-type-xls icon me-2"></i> Excel
      </a>

    </div>
  </div>
  @endcanany
  <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }} ms-3"
    data-bs-toggle="offcanvas"
    href="#filtercanvas"
    role="button"
    aria-controls="offcanvasEnd">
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
  </div>

  <div class="row">
    <div>
      <!-- Output here -->
      <div id="rcff-report-table" class="row mt-3">
        <div class="col-lg-12">
          <div class="d-flex mb-3">
            {{-- <h3 class="fw-normal">Cash Receipts Journal Report</h3> --}}
          </div>

          <div class="card mb-3">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center report-header">
                <div>
                  <h3 class="mb-0 fw-bold">Manual Journal Report</h3>
                  <div class="report-summary">
                    <span>{{ $organization->name }}</span><br>
                    <span class="fw-bold">
                      As of: {{ date('F d, Y', strtotime($startDate)) }} -
                      {{ date('F d, Y', strtotime($endDate)) }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="card border-0 shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="mb-0"><i class="ti ti-list-details me-1"></i> Manual Journal Entries</h4>
              <div class="d-flex align-items-center">
                {{-- @if ($model->journalEntries->count() > 0)
                  <span class="badge bg-success me-3 fs-6">
                    Total: {{ format2Dec($model->journalEntries->sum('debit_amount')) }}
                  </span>
                @endif --}}
                @can('create journal-entries')
                <div class="dropdown ps-2">
                    <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                      <i class="ti ti-plus me-2 icon"></i> Create New Journal Entry
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                      <a href="{{ route('portal.manual-journals.create', ['hasCustomer' => true]) }}" class="dropdown-item">
                        <i class="ti ti-circle-plus icon me-2"></i> For Customer
                      </a>

                      <a href="{{ route('portal.manual-journals.create', ['hasVendor' => true]) }}" class="dropdown-item">
                        <i class="ti ti-circle-plus icon me-2"></i> For Vendor
                      </a>

                      <a href="{{ route('portal.manual-journals.create') }}" class="dropdown-item">
                        <i class="ti ti-circle-plus icon me-2"></i> General Journal Entry
                      </a>

                    </div>
                  </div>
                  {{-- <a href="{{ route('portal.manual-journals.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> Create New Journal Entry
                  </a> --}}
                @endcan
                <a href="{{ route('portal.manual-journals.archives', array_merge(request()->all())) }}" 
                  id="archive-btn" 
                  class="btn btn-outline-primary ms-2">
                  <i class="ti ti-archive icon mx-0"></i>
                </a>
              </div>
            </div>
            
            <div class="card-body p-0">
              @include('reports.journal-reports.manual-journal.table')
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@section('modals')
  @include('_partials.modals.delete', ['entity' => 'Manual Journal Entry'])
  @include('_partials.modals.export', ['url' => route(userside(). '.journal-reports.export',array_merge(request()->all()))])


  @include('_partials.modals.batch-delete', ['url' => route('portal.manual-journals.batchDelete')])
  <x-modal.bulk-action id="batch-post" bulkids="bulkids" color="success" icon="ti ti-check"
  message="Do you really want to post the selected entries?" button="Post">
    <form id="bulk-batch-form" action="{{ route('portal.manual-journals.batchPost', array_merge(request()->all())) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>

  <x-modal.bulk-action id="batch-unpost" bulkids="bulkids" color="danger" icon="ti ti-restore"
  message="Do you really want to unpost the selected entries?" button="Unpost">
    <form id="bulk-batch-form" action="{{ route('portal.manual-journals.batchUnpost', array_merge(request()->all())) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>

  <x-modal.bulk-action id="batch-for-posting" bulkids="bulkids" color="primary" icon="ti ti-message-2-share"
  message="Do you really want to for posting the selected entries?" button="For Posting">
    <form id="bulk-batch-form" action="{{ route('portal.manual-journals.batchForPosting', array_merge(request()->all())) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>
@endsection

@push('report-filters')
  @livewire('reports.filter-components.search-input')

  @livewire('reports.filter-components.status-select', [
      'label_name' => 'Status',
      'name' => 'status',
      'options' => [
        '' => 'All Status',
        'Draft' => 'Draft',
        'For Review' => 'For Review',
        'For Posting' => 'For Posting',
        'Posted' => 'Posted'
      ]
  ])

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

@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
@endsection

@section('page-scripts')
  @include('_partials.checkbox-js')
  @include('_partials.modals.batch-delete-js')
  @include('_partials.modals.delete-js')
@endsection
