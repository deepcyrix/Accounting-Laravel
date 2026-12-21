@extends('_layouts.'.userside())

@section('title', $organization->name. ' Collection Summary Report')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.ap-aging-report.ar-layout')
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
        request()->has('period'),
        request()->filled('period_range'),
        request()->has('categories') && is_array(request()->get('categories')) && count(request()->get('categories')) > 0
    ])->contains(true);
  @endphp
  <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }}"
    data-bs-toggle="offcanvas"
    href="#filtercanvas"
    role="button"
    aria-controls="offcanvasEnd">
    <i class="ti ti-filter icon mx-0"></i>
  </a>
  <div class="dropdown ps-2">
    <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
      <i class="ti ti-file-export me-2 icon"></i> Export
    </button>
    <div class="dropdown-menu dropdown-menu-end">
      <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
        <i class="ti ti-file-type-xls icon me-2"></i> Excel
      </a>
      <a class="dropdown-item" id="pdf-export-link" href="{{ route('portal.collection-summaries.generatePdf', array_merge(request()->all(), [])) }}" target="_blank">
        <i class="ti ti-file-type-pdf icon me-2"></i> PDF
      </a>
    </div>
  </div>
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
      @include('reports.collection-summary._partials.tabmenu')
    </div>
  </div>
</div>
@endsection

@section('modals')
  @include('_partials.modals.export', ['url' => route(userside(). '.collection-summaries.export',array_merge(request()->all()))])
@endsection

@push('report-filters')
  @if($type == 'detailed')
    @livewire('components.status-select', [
      'label_name' => 'Select Invoices to view',
      'name' => 'category',
      'options' => [
          '' => 'All',
          'sales' => 'Sales Invoice',
          'service' => 'Service Billing',
          'progress-billing' => 'Progress Billing Invoice'
      ],
      'selected' => request()->get('category') ?? 'all',
      'table_type' => 'normal'
    ])
  @endif
  @if($type == 'per-customer')

    @livewire('components.entity-select', [
      'label_name'        => 'Customer',
      'name'              => 'customer_code',
      'modelClass'        => \App\Models\Customer::class,
      'valueColumn'       => ['organization_id' => $organization->id],
      'valueColumnBadgeMap' => [
          'organization_id' => ['key' => 'Organization', 'value' => $organization->name],
      ],
      'labelColumn'       => 'entry',
      'filterColumn'      => 'code',
      'selectedValue'     => request()->get('customer_code'),
      // 'labelDependencies' => ['name', 'price'],
      'table_type'        => 'livewire'
    ])
  @endif
  @if ($type == 'consolidated')
    @livewire('components.period-select', [
      'label_name' => 'Period',
      'name' => 'period',
      'selected' => request()->get('period') ?? 'annually',
      'table_type' => 'normal'
    ])
  @endif
  @php
    $defaultPeriodRange = request()->get('period_range', now()->startOfYear()->format('m/d/Y') . ' - ' . now()->endOfYear()->format('m/d/Y'));
  @endphp
  @if ($type == 'consolidated')
    @livewire('reports.filter-components.period-range-select', ['name' => 'period_range', 'period' => 'Annually', 'selected' => $defaultPeriodRange])
  @else
    @livewire('reports.filter-components.period-range-select', ['name' => 'period_range', 'period' => 'Annually', 'selected' => $defaultPeriodRange])
  @endif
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

@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
@endsection

@section('page-scripts')
@endsection
