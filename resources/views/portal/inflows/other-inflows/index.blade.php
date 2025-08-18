@extends('_layouts.portal')

@section('title', 'Other Inflows')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/components/table-scroll.css')}}">
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
  <style>
    .alert-container .alert{
      width: 448px;
    }
  </style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @can('create other-inflows')
      @include('_particles.oi-multi-new', ['side' => 'portal'])
      @endcan
      @canany(['delete other-inflows','export other-inflows'])
      @include('_partials.drop-actions', [
        // 'xlxs' => '#entity-export'
        'financial_export' => '#modal-financial-export',
        'recon_export' => '#modal-recon-export',
      ])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      @canany(['delete other-inflows','restore other-inflows','permanent-delete other-inflows'])
      <a href="{{ route('portal.other-inflows.archives') }}" class="btn btn-outline-primary" id="archive-btn">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
      @endcanany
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
  @widget('other_inflow')
  @include('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Search', 'paramName' => 'search'],
    ['display' => 'Status',      'paramName' => 'status'],
    ['display' => 'Date Range',  'paramName' => 'daterange']
  ]])
  <div id="tag_container">
    @include('portal.inflows.other-inflows.new-table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.other-inflows.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Other Inflow'])
@include('_partials.modals.export', [
  'url' => route(userside(). '.other-inflows.export', array_merge(request()->all())),
  'modal_id' => 'modal-financial-export',
])
@include('_partials.modals.export', [
  'url' => route(userside(). '.other-inflows.exportBankRecon', array_merge(request()->all())),
  'modal_id' => 'modal-recon-export',
])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    @include('components.side-filter', ['route' => route(userside(). '.other-inflows.index'), 'listedStatus' => $listedStatus])
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script type="text/javascript" src="{{ asset('doi/js/scripts/forms/date-range-picker.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.calendar-js')
@include('_partials.copy-row-js')
<script>
  $("#freq-type").select2({
    placeholder: "Select Frequency",
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  $(document).on('change', '#freq-type', function(){
    var frequency = $('#freq-type').val();
    if(frequency == 'onetime'){
      $('#expected-div').show();
      $('#period-div').hide();
      $("input[name='expected_date']").prop('required',true);
      $("input[name='range_date']").prop('required',false);
    } else {
      $('#expected-div').hide();
      $('#period-div').show();
      $("input[name='expected_date']").prop('required',false);
      $("input[name='range_date']").prop('required',true);
    }
  })
</script>
<script type="text/javascript">
  $("#project_id").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
@endsection
