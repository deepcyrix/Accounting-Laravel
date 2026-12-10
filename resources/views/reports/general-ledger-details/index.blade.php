@extends('_layouts.'.userside())

@section('title', 'General Ledger Detail Report')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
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
    $defaultPeriodRange = now()->startOfYear()->format('m/d/Y').' - '.now()->endOfYear()->format('m/d/Y');
    $hasFilters = request()->filled('categories')
      || (request()->boolean('chart_account_filter')
        && count(request()->input('chart_account_ids', [])) < $chartAccounts->count())
      || (request()->filled('period_range') && request()->input('period_range') !== $defaultPeriodRange);
  @endphp
  <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }}"
    data-bs-toggle="offcanvas"
    href="#filtercanvas"
    role="button"
    aria-controls="offcanvasEnd">
    <i class="ti ti-filter icon mx-0"></i>
  </a>

  @canany(['export general-ledger-summaries'])
  <div class="dropdown ps-2">
    <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
      <i class="ti ti-file-export me-2 icon"></i> Export
    </button>
    <div class="dropdown-menu dropdown-menu-end">
      <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
        <i class="ti ti-file-type-xls icon me-2"></i> Excel
      </a>
      <a
        class="dropdown-item"
        href="{{ route('portal.general-ledger-details.generatePdf', request()->only(['period_range', 'categories', 'chart_account_filter', 'chart_account_ids'])) }}"
        target="_blank"
        rel="noopener noreferrer">
        <i class="ti ti-file-type-pdf icon me-2"></i> PDF
      </a>
    </div>
  </div>
  @endcanany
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
      @include('reports.general-ledger-details._partials.tabmenu')
    </div>
  </div>
</div>
@endsection

@section('modals')
  <div class="modal fade" id="entity-export" tabindex="-1" aria-labelledby="exportExcelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="{{ route('portal.general-ledger-details.export') }}" class="modal-content">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title" id="exportExcelModalLabel">Export Report to Excel</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="period_range" value="{{ request('period_range', $startDate->format('m/d/Y').' - '.$endDate->format('m/d/Y')) }}">
          @foreach (request('categories', []) as $category)
            <input type="hidden" name="categories[]" value="{{ $category }}">
          @endforeach
          @if (request()->boolean('chart_account_filter'))
            <input type="hidden" name="chart_account_filter" value="1">
            @foreach (request('chart_account_ids', []) as $chartAccountId)
              <input type="hidden" name="chart_account_ids[]" value="{{ $chartAccountId }}">
            @endforeach
          @endif

          <div class="mb-3">
            <label class="form-label required">File Name</label>
            <div class="input-group custom-file-button">
              <input type="text" name="file_name" id="file_name" class="form-control" required>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-file-type-xml me-1"></i> Export Excel
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('report-filters')
  {{-- @livewire('reports.filter-components.search-input') --}}
  {{-- @if ($type == 'annually' || $type == 'monthly-breakdown')
    @livewire('reports.filter-components.year-select', [
      'name' => 'start_year',
      'year' => request()->get('start_year'),
    ])
  @endif --}}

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

  @php
    $selectedChartAccountIds = request()->boolean('chart_account_filter')
      ? array_map('strval', request()->input('chart_account_ids', []))
      : $chartAccounts->pluck('id')->map(fn ($id) => (string) $id)->all();
  @endphp
  <div class="mb-3">
    <label class="form-label">Chart of Accounts</label>
    <input type="hidden" name="chart_account_filter" value="1">
    <div class="border rounded p-2">
      <label class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="select-all-chart-accounts">
        <span class="form-check-label">Select all</span>
      </label>
      <div class="border-top pt-2" style="max-height: 260px; overflow-y: auto;">
        @foreach ($chartAccounts as $chartAccount)
          <label class="form-check">
            <input
              class="form-check-input chart-account-option"
              type="checkbox"
              name="chart_account_ids[]"
              value="{{ $chartAccount->id }}"
              {{ in_array((string) $chartAccount->id, $selectedChartAccountIds, true) ? 'checked' : '' }}>
            <span class="form-check-label">
              {{ $chartAccount->account_code ?: $chartAccount->code }} - {{ $chartAccount->label_name }}
            </span>
          </label>
        @endforeach
      </div>
    </div>
    <small class="form-text text-muted">Uncheck accounts to exclude them from the report.</small>
  </div>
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
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('select-all-chart-accounts');
    const accounts = Array.from(document.querySelectorAll('.chart-account-option'));

    const updateSelectAll = function () {
      const selectedCount = accounts.filter((account) => account.checked).length;
      selectAll.checked = accounts.length > 0 && selectedCount === accounts.length;
      selectAll.indeterminate = selectedCount > 0 && selectedCount < accounts.length;
    };

    selectAll.addEventListener('change', function () {
      accounts.forEach((account) => {
        account.checked = selectAll.checked;
      });
      updateSelectAll();
    });

    accounts.forEach((account) => account.addEventListener('change', updateSelectAll));
    updateSelectAll();
  });
</script>
@endsection
