@extends('_layouts.portal')

@section('title', 'Rolling Cashflow Forecast')

@section('vendor-styles')
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endsection

@section('page-styles')
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/rcff-reports.css') }}">
	@include('reports.aging-report.ar-layout')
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
  /*[section="cashpos"], #bank-view {
    display: none;
  }*/
  .form-select-sm {
    height: calc(1.4285714286em + 0.25rem + 2px);
    border-radius: 5px;
  }
  .form-control-sm { border-radius: 5px !important; }
	</style>
@endsection

@section('header-actions')
  <div class="d-flex col-auto ms-auto align-items-center">
    @php
      $hasFilters = collect([
        request()->has('period'),
        request()->filled('report_date'),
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
    <div class="col-auto ms-auto">
      <div class="dropdown ps-2">
        <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-file-export me-2 icon"></i> Export
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          @if ($type == 'by-category')
            <a href="#" 
              class="dropdown-item" 
              data-bs-toggle="modal" 
              data-bs-target="#exportExcelModal">
              <i class="ti ti-file-type-xls icon me-2"></i> Excel
            </a>
            <a href="#" 
              class="dropdown-item" 
              data-bs-toggle="modal" 
              data-bs-target="#exportPdfModal">
              <i class="ti ti-file-type-pdf icon me-2"></i> PDF
            </a>
          @else
            <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
              <i class="ti ti-file-type-xls icon me-2"></i> Excel
            </a>
            <a class="dropdown-item" data-bs-target="#pdf-export" data-bs-toggle="modal">
              <i class="ti ti-file-type-pdf icon me-2"></i> PDF
            </a>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="cash-pos-tabs">
      @include('reports.rolling-cash._partials.tabmenu')
    </div>
  </div>
</div>

@endsection

@section('modals')
  @include('_partials.modals.export', [
    'url' => route(userside(). '.rolling-cashflow.export', array_merge(request()->all()))
  ])
  
  @include('_partials.modals.pdf-export', [
    'modal_id' => 'pdf-export',
    'url' => route(userside(). '.rolling-cashflow.export-pdf', array_merge(
      request()->all(), 
      ['background_export' => true]
    ))
  ])
  
  @if ($type == 'by-category')
    {{-- @include('_partials.modals.export', [
      'modal_id' => 'exportExcelModal',
      'url' => route(userside(). '.rolling-cashflow.export', array_merge(request()->all()))
    ]) --}}
    
    {{-- @include('_partials.modals.pdf-export', [
      'modal_id' => 'exportPdfModal',
      'url' => route(userside(). '.rolling-cashflow.generatePdf', array_merge(
        request()->all(), 
        ['background_export' => true]
      ))
    ]) --}}
  @endif
@endsection

@push('report-filters')

  @if ($type == 'projects')
    @livewire('components.search-input', [
      'placeholder' => 'Search...',
      'name' => 'search',
      'table_type' => 'normal'
    ])
  @endif

  @if($type == 'conso' || $type == 'detailed')
    @if ($type == 'conso')

      @livewire('components.status-select', [
        'label_name' => 'Select View',
        'name' => 'perspective',
        'options' => [
          'rolling_cashflow_forecast_perspective' => 'Rolling Cashflow Forecast',
          'inflows_and_outflows_perspective' => 'Inflows & Outflows Only'
        ],
        'selected' => request()->get('perspective') ?? 'inflows_and_outflow_perspective',
        'table_type' => 'normal'
      ])
    @endif
    
    @if ($type == 'detailed')
      @livewire('components.entity-select', [
          'label_name'        => 'Project',
          'name'              => 'project',
          'modelClass'        => \App\Models\Project::class,
          'valueColumn'       => ['organization_id' => $organization->id],
          'valueColumnBadgeMap' => [
              'organization_id' => ['key' => 'Organization', 'value' => $organization->name],
          ],
          'labelColumn'       => 'name',
          'filterColumn'      => 'code',
          'selectedValue'     => request()->get('project'),
          // 'labelDependencies' => ['name', 'price'],
          'table_type'        => 'livewire'
      ])
    @endif
  
    @livewire('components.period-select', [
      'label_name' => 'Period',
      'name' => 'period',
      'selected' => request()->get('period') ?? 'daily',
      'table_type' => 'normal'
    ])
  @endif
  {{-- @livewire('components.as-of-date-input', [
    'title' => 'As Of Date',
    'name' => 'report_date',
    'label_name' => 'As Of Date',
    'value' => request('report_date', now()->format('Y-m-d')),
    'table_type' => 'normal'
  ]) --}}
  @livewire('reports.filter-components.as-of-date-input', [
    'name' => 'report_date'
  ])
  @if ($type != 'by-category')
    @livewire('reports.filter-components.category-filter')
  @endif
  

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
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
@endsection

@section('page-scripts')
@include('_particles.print-doc-js', ['entity' => 'Rolling Cash Forecast'])
<script type="text/javascript">
  (function () {
    if (typeof window.URL !== 'function') return;

    var pdfModal = document.getElementById('pdf-export');
    var pdfForm = document.getElementById('pdf-export-form');
    var excelModal = document.getElementById('entity-export');
    var excelForm = document.getElementById('batch-import-form');

    if (pdfModal && pdfForm) {
      pdfModal.addEventListener('shown.bs.modal', function () {
        var actionUrl = new URL(pdfForm.action, window.location.href);
        var liveUrl = new URL(window.location.href);

        liveUrl.searchParams.forEach(function (value, key) {
          actionUrl.searchParams.delete(key);
          actionUrl.searchParams.append(key, value);
        });

        actionUrl.searchParams.set('background_export', 'true');

        pdfForm.action = actionUrl.toString();
      });
    }

    if (excelModal && excelForm) {
      excelModal.addEventListener('shown.bs.modal', function () {
        var actionUrl = new URL(excelForm.action, window.location.href);
        var liveUrl = new URL(window.location.href);

        liveUrl.searchParams.forEach(function (value, key) {
          actionUrl.searchParams.delete(key);
          actionUrl.searchParams.append(key, value);
        });

        excelForm.action = actionUrl.toString();
      });
    }
  })();
</script>
@endsection
