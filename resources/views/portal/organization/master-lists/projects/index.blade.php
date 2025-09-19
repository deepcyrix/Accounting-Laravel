@extends('_layouts.portal')

@section('title',' Projects')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endsection

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/components/table-scroll.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        @include('portal.organization._partials.masterlist-sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          @cannot('list projects')
            <div id="error-section">
              <div class="empty">
                <div class="mb-4">
                  <img src="{{ asset('doi/images/illustrations/403.png') }}" height="128" alt="Restricted Access">
                </div>
                <p class="empty-title">Access Denied</p>
                <p class="empty-subtitle text-muted">
                    Your account has restricted access to this page. <br>Please contact your organization admin or customer support for assistance.
                </p>
              </div>
            </div>
          @endcannot
          @can('list projects')
          {{-- <h2 class="mt-1 mb-4">Projects</h2> --}}
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                @can('create projects')
                  @php
                    $hasInternalProject = App\Models\Project::organizationWide()->where('code', 'like', '%00000')->exists();
                  @endphp
                  @if (!$hasInternalProject)
                    <form action="{{ route('portal.projects.createDefaultProject') }}" method="POST" enctype="multipart/form-data">
                      @csrf
                      <button class="btn btn-outline-primary me-2">
                        Create a Internal Project
                      </button>
                    </form>
                  @endif
                  <a class="store-project btn btn-primary store-record me-2" id="project-create" data-bs-toggle="modal" data-bs-target="#project-create-modal">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                @endcan
                @canany(['delete projects','restore projects','permanent-delete projects'])
                  <a id="archive-btn" href="{{ route('portal.projects.archives') }}" id="archive-btn" class="btn btn-outline-primary me-2" data-bs-toggle="tooltip" data-bs-placement="left" title="Go to Archived List">
                    <i class="ti ti-archive icon mx-0"></i>
                  </a>
                @endcanany
                @canany(['delete projects', 'export projects'])
                  @include('_partials.drop-actions', [])
                @endcanany
                {{-- Filter Feature buttons commented out START--}}
                {{-- <a id="show-filter-btn" class="btn btn-outline-primary ms-2">
                  <i class="ti ti-filter icon"></i>
                  Show filter
                </a>

                <a id="hide-filter-btn" class="btn btn-outline-primary ms-2 d-none">
                  <i class="ti ti-filter-off icon"></i>
                  Hide filter
                </a> --}}
                {{-- Filter Feature buttons commented out END--}}
              </div>
            </div>
          </div>

          <div id="masterlist-stats" class="row mb-1">
            @widget('masterlist.project')
          </div>

          {{-- Filter Feature commented out START--}}
          <!-- <div id="masterlist-stats" class="row mb-1">
            <div class="col-sm-6 col-lg-2 mb-2">
              <a href="#" class="card card-sm p-0">
                <div class="card-body p-2">
                  <div class="row align-items-center">
                    <div class="col-auto ps-2">
                      <span class="avatar avatar-xs fs-3 bg-primary-lt"><i class="ti ti-users"></i></span>
                    </div>
                    <div class="col">
                      <div class="fw-bold fs-4">120 <span class="subheader">Projects</span></div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-sm-6 col-lg-2 mb-2">
              <a href="#" class="card card-sm p-0">
                <div class="card-body p-2">
                  <div class="row align-items-center">
                    <div class="col-auto ps-2">
                      <span class="avatar avatar-xs fs-3 bg-green-lt"><i class="ti ti-check"></i></span>
                    </div>
                    <div class="col">
                      <div class="fw-bold fs-4">80 <span class="subheader">Active</span></div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="col-sm-6 col-lg-2 mb-2">
              <a href="#" class="card card-sm p-0">
                <div class="card-body p-2">
                  <div class="row align-items-center">
                    <div class="col-auto ps-2">
                      <span class="avatar avatar-xs fs-3 bg-pink-lt"><i class="ti ti-plug-off"></i></span>
                    </div>
                    <div class="col">
                      <div class="fw-bold fs-4">40 <span class="subheader">Deactivated</span></div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div id="masterlist-filter" class="card mb-3 border-primary d-none">
            <div class="card-body pb-2">
              <div class="subheader mb-2">Filter</div>
              <form action="#" >
                <div class="row mb-2 ms-1">
                  <div class="col-3">
                    <select class="dynamic-filter tblr-input-round" name="filter-field">
                      <option value="1">Project Name</option>
                      <option value="2">Project Lead</option>
                      <option value="3">Customer</option>
                      <option value="4">Vendor</option>
                      <option value="5">Contract File</option>
                      <option value="6">Location</option>
                      <option value="7">Start Date</option>
                      <option value="8">Expected Completion Date</option>
                      <option value="9">Currency</option>
                      <option value="10">Tax Type</option>
                      <option value="11">Tags</option>
                    </select>
                  </div>

                  <div class="col-2">
                    <select class="dynamic-filter condition-select tblr-input-round" name="filter-condition">
                      <option value="has value">has value{{--  (Dropdown values) --}}</option>
                      <option value="contains">contains{{--  (Text-input) --}}</option>
                      <option value="equals">equals{{--  (Text-input) --}}</option>
                      <option value="is greater than">is greater than{{--  (Number-input) --}}</option>
                      <option value="is less than">is less than{{--  (Number-input) --}}</option>
                      <option value="is between">is between{{--  (Number-input/Date input) --}}</option>
                      <option value="is empty">is empty</option>
                      <option value="is not empty">is not empty</option>
                    </select>
                  </div>
                  <div class="col-3 dynamic-input-group" data-condition="has value">
                    <select class="dynamic-filter tblr-input-round" name="filter-vals" multiple>
                      <option value="1">None Uploaded</option>
                      <option value="2">Agreement</option>
                      <option value="3">Amendment</option>
                      <option value="4">Addendum</option>
                    </select>
                  </div>
                  {{-- contains --}}
                  <div class="col-3 dynamic-input-group d-none" data-condition="contains">
                    <input type="text" class="form-control" placeholder="Enter partial text">
                  </div>

                  {{-- equals --}}
                  <div class="col-3 dynamic-input-group d-none" data-condition="equals">
                    <input type="text" class="form-control" placeholder="Enter exact match">
                  </div>

                  {{-- greater/less than number data --}}
                  <div class="col-3 dynamic-input-group d-none" data-condition="is greater than">
                    <input type="number" class="form-control" placeholder="Enter number">
                  </div>
                  <div class="col-3 dynamic-input-group d-none" data-condition="is less than">
                    <input type="number" class="form-control" placeholder="Enter number">
                  </div>

                  {{-- is between: number data --}}
                  <div class="col-6 d-flex d-inline align-items-center dynamic-input-group d-none" data-condition="is between">
                    <input type="number" class="form-control" placeholder="Start value">
                    <span class="px-2">and</span>
                    <input type="number" class="form-control" placeholder="End value">
                  </div>

                  {{-- is between: date data --}}
                  <div class="col-4 d-flex d-inline align-items-center dynamic-input-group d-none">
                    <input type="text" name="filter-date" class="form-control" />
                  </div>
                  <div class="dynamic-input-group col-auto d-none" data-condition="is empty"></div>
                  <div class="dynamic-input-group col-auto d-none" data-condition="is not empty"></div>
                  <div class="row mt-2 mb-1">
                    <div class="col-auto"><button class="btn btn-primary" type="submit">Apply Filter</button></div>
                  </div>
                </div>
              </form>
            </div>
          </div> -->
          {{-- Filter Feature commented out START--}}

          <div id="tag_container">
            @include('portal.organization.master-lists.projects.table')
          </div>
          @endcan
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.projects.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Project'])
<div class="modal modal-right fade" id="project-create-modal" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project-title">Create Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="needs-validation" novalidate id="project-create-form" method="POST" enctype="multipart/form-data" action="{{ route('portal.projects.quickCreate') }}">
        @csrf
        <div class="modal-body">
          <div class="row">
            <div class="col-12 mb-3" id="for-customer">
              <label for="customer_id" class="form-label required">For Customer</label>
              <select name="customer_id" class="form-select customerselect" id="customer_id" required>
                <option value=""></option>
                @foreach(auser()->organization?->customers as $customer)
                  <option value="{{ $customer->id }}">{{ $customer?->entry }}</option>
                @endforeach
              </select>
              @include('_partials.validation', [
                'invalid' => 'select Customer'
              ])
            </div>
            {{-- <div class="col-12 mb-3" id="for-vendor">
              <label for="vendor_id" class="form-label">For Disbursement</label>
              <select name="vendors[]" class="form-select customerselect" multiple id="vendor_id">
                @foreach(auser()->organization?->vendors as $vendor)
                  <option value="{{ $vendor->id }}">{{ $vendor?->entry }}</option>
                @endforeach
              </select>
              @include('_partials.validation', [
                'invalid' => 'select Vendor'
              ])
            </div> --}}
            <div class="col-12 mb-3">
              <label for="project-name" class="form-label required">Name</label>
              <input type="text" name="name" id="project-name" class="form-control" placeholder="Name" required>
              @include('_partials.validation', [
                  'invalid' => 'enter name'
                ])
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Remarks <span class="text-small">(Optional)</span></label>
              <textarea id="remarks" class="form-control mb-3" name="remarks" rows="4" placeholder="Enter Remarks"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal" aria-label="Close">
            Cancel
          </button>
          <button type="submit" id="project-submit-btn" class="btn btn-primary flex-grow-1">
            Create Project
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal modal-blur fade" id="entity-deactivate" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <form id="entity-deactivate-form" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-3">
          <h3 class="text-start mt-1">Deactivate Project </h4>
          <div class="modal-body py-0 mt-3">
            <div class="alert alert-important bg-warning-lt mt-3">
              <div class="d-flex">
                <div class="me-1">
                <i class="ti ti-alert-triangle icon text-yellow"></i>

                </div>
                <div class="text-start text-muted">
                  Note: This entry has associated transactions in Inflows. Deactivating it will prevent it from appearing in select options, but it will still be included in the <b>reports</b>.
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-danger w-100" data-bs-dismiss="modal">
                  <i class="ti ti-plug-off me-1"></i> Deactivate
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="modal modal-blur fade" id="entity-activate" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <form id="entity-activate-form" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-success"></div>
        <div class="modal-body text-center py-3">
          <h3 class="text-start mt-1">Activate Project </h4>
          <div class="modal-body py-0 mt-3">
            <div class="alert alert-important bg-warning-lt mt-3">
              <div class="d-flex">
                <div class="me-1">
                <i class="ti ti-info-circle icon text-primary"></i>

                </div>
                <div class="text-start text-muted">
                  Note: Re-activating it will make it visible in select options again.
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-success w-100" data-bs-dismiss="modal">
                  <i class="ti ti-plug me-1"></i> Activate
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('vendor-scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
<script>
  $(".dynamic-filter").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Field"
  });
</script>{{--
<script>
  $(".dynamic-filter-tags").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Field",
    tag
  });
</script> --}}
<script type="text/javascript">
  $('.customerselect').select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select",
    // allowClear: true,
    dropdownParent: $('#project-create-modal')
  });
</script>
<script>

  $(document).on('click', '.store-record', function () {
    var url = route('portal.projects.quickCreate');
    var modal = $('#project-create-modal');
    var form = $('#project-create-form');

    form.attr('action', url);
    modal.find('#project-title').text('Create Project')
    modal.find('#project-submit-btn').text('Create Project');
    form.find('input[name=_method]').val('PATCH');

    //Clears out the whole inputs in the form
    $(':input','#project-create-modal')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);

    $('.customerselect').val('').trigger('change');
  });

  $(document).on('click', '.project-edit', function () {
      var id = $(this).data('id');
      var cipher = $(this).data('cipher');
      $("#vendor_id").val(null).trigger('change');
      $.get(route('portal.projects.edit', id), function (data) {
        if(data.customer){
          $('#type').val('customer').trigger('change');
          $('#customer_id').val(data.customer.id).trigger('change');
        }

        if(data.vendors){
          $.each(data.vendors, function(index,vendor){
            $("#vendor_id option[value='"+ vendor.id +"']").prop("selected", true).trigger('change');
          });
        }
        $('#project-name').val(data.name)
        $('#remarks').val(data.remarks)
      })
      $('#project-submit-btn').html('Update Project')
      $('#project-title').html('Update Project')
      $('#project-create-form').attr('action', route('portal.projects.quickUpdate', cipher));
      $('#project-create-form').find('input[name=_method]').val('PATCH');

      $('<input>').attr({
        type: 'hidden',
        name: 'project_id',
        value: id,
        id: 'project-id'
      }).appendTo('#project-create-form')
  })

  // $(document).on('click','#project-submit-btn', function(){
  //   window.location.reload();
  // });
</script>
<script>
  $(document).ready(function() {
    $('#type').change(function() {
        var selectedOption = $(this).val();
        $('.customerselect').val('').trigger('change');
        if (selectedOption === 'vendor') {
            $('#for-vendor').show();
            $('#for-customer').hide();
            $('#vendor_id').prop('disabled',false)
            $('#customer_id').prop('disabled',true)
        } else if (selectedOption === 'customer') {
            $('#for-vendor').hide();
            $('#for-customer').show();
            $('#customer_id').prop('disabled',false)
            $('#vendor_id').prop('disabled',true)
        } else {
            $('#for-vendor').hide();
            $('#for-customer').hide();
        }
    });
  });

</script>
<script type="text/javascript">
  $('#entity-deactivate').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-deactivate-form').attr('action', url);
  });
</script>
<script type="text/javascript">
  $('#entity-activate').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-activate-form').attr('action', url);
  });
</script>
<script>
  $(function() {
    $('input[name="filter-date"]').daterangepicker({ startDate: moment(), endDate: moment().add(7, 'day')});
  });
</script>

{{-- Filter Scripts Commented out --}}
{{-- <script type="text/javascript">
  $(document).ready(function() {
  $('#show-filter-btn').on('click', function() {
    $('#masterlist-filter').removeClass('d-none');
    $(this).addClass('d-none');
    $('#hide-filter-btn').removeClass('d-none');
  });

  $('#hide-filter-btn').on('click', function() {
    $('#masterlist-filter').addClass('d-none');
    $(this).addClass('d-none');
    $('#show-filter-btn').removeClass('d-none');
  });
});
</script>
<script type="text/javascript">
$(document).ready(function() {
  // For handling of condition dropdown change
  $('.condition-select').on('change', function() {
    var selectedCondition = $(this).val();  // Get the selected condition value
    console.log('Selected condition:', selectedCondition); // For debugging

    // Hide all input groups
    $('.dynamic-input-group').addClass('d-none');

    // Show the relevant input group
    $('.dynamic-input-group[data-condition="' + selectedCondition + '"]').removeClass('d-none');
  });

  // Initialize the visibility of the condition fields based on the selected value
  var initialCondition = $('.condition-select').val();  // Get the initial selected condition
  $('.dynamic-input-group[data-condition="' + initialCondition + '"]').removeClass('d-none');  // Show the corresponding field
});

</script> --}}

{{-- Filter Scripts Commented out --}}
@endsection
