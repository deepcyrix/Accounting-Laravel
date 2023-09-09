@extends('_layouts.portal')

@section('title', 'Other Inflows')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @can('create otherinflows')
      <a href="{{ route('portal.other-inflows.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Other Inflow
      </a>
      @endcan
      @canany(['delete otherinflows','restore otherinflows','permanent-delete otherinflows'])
      <a href="{{ route('portal.other-inflows.archives') }}" class="btn btn-outline-primary" id="archive-btn">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @endcanany
      @canany(['batch-delete otherinflows','export otherinflows'])
      @include('_partials.drop-actions', ['xlxs' => route('portal.reports.others-xlsx')])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
      </a>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  @widget('other_inflow')
  <div id="tag_container">
    @include('portal.inflows.other-inflows.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.other-inflows.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Other Inflow'])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
      <form action="{{ route('portal.other-inflows.index') }}" method="GET">
      @csrf
        <div class="form-floating mb-3">
          <input type="text" name="daterange" class="form-control daterange" id="floating-input" autocomplete="off">
          <label for="floating-input">Date</label>
        </div>
        <div class="mt-3">
          <button class="btn" type="reset" data-bs-dismiss="offcanvas">
              Dismiss
          </button>
          <button class="btn" type="reset">
              Reset
          </button>
          <button class="btn btn-primary" type="submit" data-bs-dismiss="offcanvas">
              Generate
          </button>
        </div>
      </form>
  </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-building-bank me-1"></i><span id="form-title">Add Bank Account</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Project</label>
          <select class="basic form-select" name="project_id" id="project_id" required>
            <option value="" selected disabled>Select Project</option>
            @foreach ($projects as $project)
              <option value="{{$project->id}}">
                {{$project->name}}
              </option>
            @endforeach
          </select>
          @include('_particles.validation', [
            'invalid' => 'select project'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Customer</label>
          <select class="customerselect form-select" name="customer_id" id="customer-select" required>
            <option value="" selected disabled>Select Customer</option>
            @foreach($customers as $customer)
              <option value="{{ $customer->id }}">{{ $customer->entry }}</option>
            @endforeach
          </select>
          @include('_particles.validation', [
            'invalid' => 'select customer'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Description</label>
          <textarea class="form-control" name="description" rows="2" placeholder="Description" required></textarea>
          @include('_particles.validation', [
            'invalid' => 'enter description'
          ])
        </div>

        <div class="mb-3">
          <label class="form-label">Frequency</label>
          <select class="basic tblr-input-round" name="frequency" id="freq-type">
            <option></option>
            <option value="onetime">Onetime</option>
            <option value="daily">Daily</option>
            <option value="weekly">Weekly</option>
            <option value="monthly">Monthly</option>
            <option value="quarterly">Quarterly</option>
            <option value="yearly">Yearly</option>
          </select>
          @include('_particles.validation', [
            'invalid' => 'select frequency'
          ])
        </div>
        <div id="expected-div" class="mb-3">
          <label class="form-label required">Expected Date</label>
          <input type="date" class="form-control" name="expected_date" required="true">
          @include('_particles.validation', [
            'invalid' => 'enter expected date'
          ])
        </div>
        <div id="period-div" class="mb-3" style="display: none;">
          <label class="form-label required">Applicable Period</label>
          <input id="reportrange" type="text" class="form-control" name="range_date" required="false">
          @include('_particles.validation', [
            'invalid' => 'select applicable period'
            ])
        </div>

				<div class="mb-3">
          <label class="form-label required">Expected Amount</label>
          <input type="number" class="form-control" name="expected_amt" required>
          @include('_particles.validation', [
            'invalid' => 'enter expected amount'
          ])
        </div>
				<div class="mb-3">
          <label class="form-label">Actual Amount(optional)</label>
          <input type="number" class="form-control" name="actual_amt">
          @include('_particles.validation', [
            'invalid' => 'enter actual amount'
          ])
        </div>
				{{-- <div class="mb-3">
          <label class="form-label required">Status</label>
          <select class="basic form-select" name="status" id="status" required>
            <option value="" selected disabled>Select status</option>
						<option value="active">Active</option>
						<option value="received">Received</option>
          </select>
          @include('_particles.validation', [
            'invalid' => 'select project'
          ])
        </div>
				<div class="mb-3">
          <label class="form-label">Received Date</label>
          <input type="date" class="form-control" name="received_date">
          @include('_particles.validation', [
            'invalid' => 'enter received date'
          ])
        </div> --}}
				<div class="mb-3">
          <label class="form-label">Notes</label>
          <textarea class="form-control" name="notes" rows="2" placeholder="Notes"></textarea>
          @include('_particles.validation', [
            'invalid' => 'enter notes'
          ])
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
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
      offcanvas.find('#form-submit-btn').text('UPDATE');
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
