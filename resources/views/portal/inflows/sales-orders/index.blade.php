@extends('_layouts.portal')

@section('title', 'Sales Orders')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      <a href="{{ route('portal.sales-orders.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Sales Order
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  <!--Start of Filter Forms -->
  <div class="col-12 mb-3" id="filter-zone">
    <div class="card">
      <form action="{{ route('portal.sales-orders.index') }}" method="GET">
      @csrf
        <div class="card-body px-3">
          <div class="row">
            <div class="col-4">
              <div class="form-floating">
                <select class="form-select filter-select" name="filter_bank_account" id="floatingSelect" aria-label="Select Bank Account">
                  <option>--</option>
                  <option>BDO - ending with 4404 (Savings Account)</option>
                  <option>BPI - ending with 8193 (Checking Account)</option>
                </select>
                <label for="floating-input">Bank Account</label>
              </div>
            </div>
            <div class="col-4">
              <div class="form-floating mb-3">
                <select class="form-select select2" name="filter_year" id="floatingSelect" aria-label="Select Year">
                  <option>--</option>
                  <option>2022</option>
                  <option>2021</option>
                </select>
                <label for="floating-input">Year</label>
              </div>
            </div>
            <div class="col-4">
              <div class="form-floating mb-3">
                <input type="text" name="daterange" class="form-control daterange" id="floating-input" autocomplete="off">
                <label for="floating-input">Date</label>
              </div>
            </div>
          </div>
          <div class="row align-items-center">
            <div class="col">
              <h3><i class="ti ti-filter"></i> Sales Order Filter</h3>
            </div>
            <div class="col-auto">
              <button type="reset" class="btn btn-secondary">
                Reset
              </button>
              <button type="submit" class="btn btn-primary">
                Generate
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
  <!--End of Filter Forms -->
  <div class="col-12">
    <a class="btn btn-primary" href="{{ route('portal.reports.sales-xlsx') }}">Export</a>
  </div>
  <div id="tag_container">
    @include('portal.inflows.sales-orders.table')
  </div>
</div>
@endsection

@section('modals')
<div class="modal modal-blur fade" id="batch-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('portal.sales-orders.batchDelete') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure?</h3>
          <div class="text-muted">Be careful!<br> Do you really want to remove <span class="idLength"></span> items?<br> This action can be undone in archive if you have permission.</div>
          <input type="hidden" name="bulkids" id="bulkids" required>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-danger w-100" data-bs-dismiss="modal">
                  <i class="ti ti-trash me-1"></i>Delete <span class="idLength mx-1"></span> items
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@include('_partials.delete-modal', ['entity' => 'Sales Order'])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="add-org" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-building-skyscraper me-1"></i><span id="form-title">Add Organization</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Platforms <i>(can select multiple)</i></label>
          <select id="platform-select" class="platformselect" name="platforms[]" multiple required>
            {{-- @foreach($platforms as $platform)
              <option value="{{ $platform->id }}">{{ $platform->name }}</option>
            @endforeach --}}
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter platform name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Organization Name</label>
          <input type="text" class="form-control" name="name" placeholder="Enter organization name" id="validationName" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter organization name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Type</label>
          <select class="basic tblr-input-round" name="type" id="org-type" required>
            <option></option>
            <option value="local">Local</option>
            <option value="foreign">Foreign</option>
            <option value="deep">Deep</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select organization type
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Status</label>
          <select class="basic tblr-input-round" name="status" id="org-status" required>
            <option></option>
            <option value="onboarding" selected>Onboarding</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="archived">Archived</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select status
          </div>
        </div>
        <div class="mb-3">
          <div class="d-flex py-1 align-items-center">
            <span id="logo-span" class="avatar avatar-lg me-2" style="background-image: url({{ asset('doi/assets/branding/fw-logo-icon.png')  }})"></span>
              <div class="flex-fill">
                <div class="form-label">Logo <i>(Optional)</i></div>
                <input type="file" name="logo" class="form-control" />
                <span>Please upload image less than 5MB.</span>
              </div>
          </div>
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
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')
<script type="text/javascript">
  $(function() {
    @if(emptyFlag(request()->daterange))
      momentStart = moment().startOf('month');
      momentEnd = moment().endOf('month');
    @else
      momentStart = moment('{{ session()->get('startdate') }}').format('MM/DD/YYYY hh:mm:ss');
      momentEnd = moment('{{ session()->get('enddate') }}').format('MM/DD/YYYY hh:mm:ss');
    @endif
    $('.daterange').daterangepicker({
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month': [moment().startOf('month'), moment().endOf('month')],
        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      },
      alwaysShowCalendars: true,
      startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
      endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
    },
    function(start, end, label) {
      console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
    });
  });
</script>

<script type="text/javascript">
  $(".platformselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Platforms..",
    dropdownParent: $('#add-org')
  });
  $("#org-status").select2({
    placeholder: "Select Status",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#add-org')
  });
  $("#org-type").select2({
    placeholder: "Select Type",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#add-org')
  });
</script>
@endsection
