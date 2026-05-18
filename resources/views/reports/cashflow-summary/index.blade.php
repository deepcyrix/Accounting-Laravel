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
	@include('reports.aging-report.ar-layout')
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
          @if ($type == 'by-category')
            <a href="#" 
              class="dropdown-item" 
              data-bs-toggle="modal" 
              data-bs-target="#exportExcelModal">
              <i class="ti ti-file-type-pdf icon me-2"></i> Excel
            </a>
          @else
            <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
              <i class="ti ti-file-type-xls icon me-2"></i> Excel
            </a>
          @endif

          @if ($type == 'by-category')
            <a href="#" 
              class="dropdown-item" 
              data-bs-toggle="modal" 
              data-bs-target="#exportPdfModal">
              <i class="ti ti-file-type-pdf icon me-2"></i> PDF
            </a>
          @else
            <a class="dropdown-item" href="{{ route('portal.cashflow.generatePdf', array_merge(request()->all(), ['type' => $type])) }}" target="_blank">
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
    <div>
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
  @if($type == 'conso' || $type == 'detailed')

    @livewire('components.status-select', [
      'label_name' => 'Select View',
      'name' => 'perspective',
      'options' => [
        'inflows_and_outflow_perspective' => 'Inflow & Outflow',
        'excluding_vat_perspective' => 'Excluding VAT',
        'with_cash_balance_perspective' => 'with Cash Balance Beginning & Ending'
      ],
      'selected' => request()->get('perspective') ?? 'inflows_and_outflow_perspective',
      'table_type' => 'normal'
    ])
    @livewire('components.period-select', [
      'label_name' => 'Period',
      'name' => 'period',
      'selected' => request()->get('period') ?? 'daily',
      'table_type' => 'normal'
    ])
    @livewire('reports.filter-components.period-range-select', ['name' => 'period_range'])
  @endif
  @if ($type == 'projects' || $type == 'by-category')
    @livewire('reports.filter-components.view-option-select',[
      'name' => 'date_view',
      'label_name' => 'Date View',
      'options' => [
        'as_of_date' => 'As of Date',
        // 'custom_date_range' => 'Custom Date Range',
      ]
    ])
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
  @endif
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
