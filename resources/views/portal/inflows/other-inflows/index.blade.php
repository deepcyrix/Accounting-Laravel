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
      @canany(['batch-delete other-inflows','export other-inflows'])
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
    ['display' => 'Status',      'paramName' => 'status'],
    ['display' => 'Date Range',  'paramName' => 'daterange']
  ]])
  <div id="tag_container">
    @include('portal.inflows.other-inflows.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.other-inflows.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Other Inflow'])
@include('_partials.modals.export', [
  'url' => route(userside(). '.other-inflows.export'),
  'modal_id' => 'modal-financial-export',
])
@include('_partials.modals.export', [
  'url' => route(userside(). '.other-inflows.exportBankRecon'),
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
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.other-inflows.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Other Inflow');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');``

    //Clears out the whole inputs in the form
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var code = $(this).data('code');
    var offcanvas = $('#offcanvas-form');
    var url = route('portal.other-inflows.update', code);

    $('#form-title').text('Edit Other Inflow');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.other-inflows.edit', mod_id), function (data) {
      offcanvas.find('#project_id').val(data.project_id).trigger('change');
      offcanvas.find('.customerselect').val(data.customer_id).trigger('change');
      offcanvas.find('textarea[name="description"]').val(data.description);
      offcanvas.find('input[name="expected_amt"]').val(data.expected_amt);
      offcanvas.find('input[name="actual_amt"]').val(data.actual_amt);
      offcanvas.find('textarea[name="notes"]').val(data.notes);
      offcanvas.find('#freq-type').val(data.frequency).trigger('change');
      if(data.frequency == 'onetime'){
        $('#expected-div').show();
        $('#period-div').hide();
        $("input[name='expected_date']").prop('required',true);
        $("input[name='range_date']").prop('required',false);
        offcanvas.find('input[name="expected_date"]').val(data.formattedExpDate);
      } else {
        $('#expected-div').hide();
        $('#period-div').show();
        $("input[name='expected_date']").prop('required',false);
        $("input[name='range_date']").prop('required',true);

        var startdate = new Date(data.start_date);
        var formattedStartDate = startdate.toLocaleDateString('en-US', {
          month: '2-digit',
          day: '2-digit',
          year: 'numeric'
        });

        var enddate = new Date(data.end_date);
        var formattedEndDate = enddate.toLocaleDateString('en-US', {
          month: '2-digit',
          day: '2-digit',
          year: 'numeric'
        });

        offcanvas.find('input[name="range_date"]').val(formattedStartDate + ' - ' + formattedEndDate);
      }
      offcanvas.find('#form-submit-btn').text('Update');
    });
  });
</script>
<script type="text/javascript">
  $("#project_id").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
@endsection
