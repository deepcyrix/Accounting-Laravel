@extends('_layouts.'.userside())

@section('title', "Cash Flow Summary")

@section('vendor-styles')
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
  <link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
  <link href="{{asset('css/tabler-vendors.min.css')}}" rel="stylesheet"/>
@endsection

@section('page-styles')
  <link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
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
	</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    @php
      $hasFilters = collect([
        request()->has('period'),
        request()->filled('period_range'),
        request()->has('categories') && is_array(request()->get('categories')) && count(request()->get('categories')) > 0
      ])->contains(true);
    @endphp
  <div class="d-flex col-auto ms-auto align-items-center">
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
        <a class="dropdown-item" href="{{ route('portal.cashflow.generatePdf', array_merge(request()->all(), ['type' => $type])) }}" target="_blank">
          <i class="ti ti-file-type-pdf icon me-2"></i> PDF
        </a>
      </div>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="cash-pos-tabs">
      @include('reports.cashflow-summary._partials.tabmenu')
    </div>
  </div>
</div>
@endsection

@section('modals')
  @include('_partials.modals.export', ['url' => route(userside(). '.cashflow.export', array_merge(request()->all()))])
@endsection

@push('report-filters')
  @if ($type == 'detailed')
    @livewire('reports.filter-components.project-select',[
      'name' => 'project',
      'requestProject' => $project
    ])
  @endif
  @if($type == 'conso' || $type == 'detailed')
    @livewire('reports.filter-components.view-option-select',[
      'name' => 'perspective',
      'label_name' => 'Select View',
      'options' => [
        'inflows_and_outflow_perspective' => 'Inflow & Outflow',
        'excluding_vat_perspective' => 'Excluding VAT',
        'with_cash_balance_perspective' => 'with Cash Balance Beginning & Ending'
      ]
    ])
    @livewire('reports.filter-components.period-select', [
      'name' => 'period',
      'options' => [
        'Daily' => 'Daily', 
        'Weekly' => 'Weekly', 
        'Monthly' => 'Monthly', 
        'Quarterly' => 'Quarterly', 
        'Annually' => 'Annually'
      ]
    ])
    @livewire('reports.filter-components.period-range-select', ['name' => 'period_range'])
  @endif
  @if ($type == 'projects')
    @livewire('reports.filter-components.view-option-select',[
      'name' => 'date_view',
      'label_name' => 'Date View',
      'options' => [
        'as_of_date' => 'As of Date',
        // 'custom_date_range' => 'Custom Date Range',
      ]
    ])
    @livewire('reports.filter-components.as-of-date-input', [
      'name' => 'report_date'
    ])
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
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  {{-- <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script> --}}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
  <script src="{{ asset('libs/litepicker/dist/litepicker.js') }}"></script>
  {{-- <script src="{{ asset ('doi/js/scripts/forms/form-elements.js')}}"></script> --}}
@endsection

@section('page-scripts')
@include('_particles.print-doc-js', ['entity' => 'Rolling Cash Forecast'])

<script>
$("#doc-printer-view-btn").click(function(){
  $("#doc-printer-btn").removeClass("d-none")
  $("#rcff-reportt").removeClass("d-none")
  $("#doc-table-view-btn").removeClass("d-none")
  $("#doc-printer-view-btn").addClass("d-none")
  $("#rcff-report-table").addClass("d-none")
})
$("#doc-table-view-btn").click(function(){
  $("#doc-printer-btn").addClass("d-none")
  $("#rcff-reportt").addClass("d-none")
  $("#doc-table-view-btn").addClass("d-none")
  $("#doc-printer-view-btn").removeClass("d-none")
  $("#rcff-report-table").removeClass("d-none")
})
</script>
@endsection
