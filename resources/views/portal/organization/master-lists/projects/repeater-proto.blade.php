{{-- Filtering repeater prototype: not working --}}

@extends('_layouts.portal')

@section('title',' Projects')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endsection

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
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
          {{-- <h2 class="mt-1 mb-4">Projects</h2> --}}
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                @can('create projects')
                  <a class="store-project btn btn-primary store-record me-2" id="project-create" data-bs-toggle="modal" data-bs-target="#project-create-modal">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                @endcan
                @canany(['batch-delete projects', 'export projects'])
                  @include('_partials.drop-actions', [])
                @endcanany
                <a id="show-filter-btn" class="btn btn-outline-primary ms-2">
                  <i class="ti ti-filter icon"></i>
                  Show filter
                </a>

                <a id="hide-filter-btn" class="btn btn-outline-primary ms-2 d-none">
                  <i class="ti ti-filter-off icon"></i>
                  Hide filter
                </a>
              </div>
            </div>
          </div>
          <div id="masterlist-stats" class="row mb-1">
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
              <form action="#" class="multiple-repeater">
                <div data-repeater-list="multiple">
                  <div class="row mb-2 ms-1" data-repeater-item id="repeater-row-1">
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

                    <div class="col-3 dynamic-input-group d-none" data-condition="contains">
                      <input type="text" class="form-control" placeholder="Enter partial text">
                    </div>
                    <div class="col-3 dynamic-input-group d-none" data-condition="equals">
                      <input type="text" class="form-control" placeholder="Enter exact match">
                    </div>

                    <div class="col-3 dynamic-input-group d-none" data-condition="is greater than">
                      <input type="number" class="form-control" placeholder="Enter number">
                    </div>
                    <div class="col-3 dynamic-input-group d-none" data-condition="is less than">
                      <input type="number" class="form-control" placeholder="Enter number">
                    </div>

                    {{-- is between: number --}}
                    <div class="col-6 d-flex d-inline align-items-center dynamic-input-group d-none" data-condition="is between">
                      <input type="number" class="form-control" placeholder="Start value">
                      <span class="px-2">and</span>
                      <input type="number" class="form-control" placeholder="End value">
                    </div>

                    {{-- is between: date --}}
                    <div class="col-4 d-flex d-inline align-items-center dynamic-input-group d-none">
                      <input type="text" name="filter-date" class="form-control" />
                    </div>
                    {{-- <div class="col-6 d-flex d-inline align-items-center dynamic-input-group d-none" data-condition="is between">
                      <input type="date" class="form-control">
                      <span class="px-2">and</span>
                      <input type="date" class="form-control">
                    </div> --}}
                    <div class="dynamic-input-group col-auto d-none" data-condition="is empty"></div>
                    <div class="dynamic-input-group col-auto d-none" data-condition="is not empty"></div>
                    <div class="col-auto">
                      <button class="btn btn-icon btn-ghost-danger" type="button" data-repeater-delete>
                        <i class="ti ti-trash icon"></i>                 
                      </button>
                    </div>
                  </div>
                </div>
                <div class="row mt-3 mb-2">
                  <div class="col-auto">
                    <button class="non-focus btn btn-outline-primary" type="button" data-repeater-create>
                      <i class="ti ti-plus icon me-1"></i>Add condition
                    </button>
                  </div>
                  <div class="col-auto"><button class="btn btn-primary" type="submit">Apply Filter</button></div>
                </div> 
              </form>
            </div>
          </div>

          <div id="tag_container">
            @include('portal.organization.master-lists.projects.table')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.projects.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Project'])
<div class="modal modal-right fade" id="project-create-modal" tabindex="-1" role="dialog" aria-hidden="true">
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
            <div class="col-12 mb-3" id="for-vendor">
              <label for="vendor_id" class="form-label">For Disbursement</label>
              <select name="vendors[]" class="form-select customerselect" multiple id="vendor_id">
                @foreach(auser()->organization?->vendors as $vendor)
                  <option value="{{ $vendor->id }}">{{ $vendor?->entry }}</option>
                @endforeach
              </select>
              @include('_partials.validation', [
                'invalid' => 'select Vendor'
              ])
            </div>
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
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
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
      $.get(route('project.fetch', id), function (data) {
        if(data.project.customer_id){
          $('#type').val('customer').trigger('change');
          $('#customer_id').val(data.project.customer_id).trigger('change');
        }

        if(data.project.vendor_id){
          $('#type').val('vendor').trigger('change');
          $('#vendor_id').val(data.project.vendor_id).trigger('change');
        }
        $('#project-name').val(data.project.name)
        $('#remarks').val(data.project.remarks)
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
<!--script>
$('.multiple-repeater').repeater({
  show: function () {
    $(this).slideDown();
  },
  hide: function (deleteElement) {
    if (confirm('Are you sure you want to delete this element?')) {
      $(this).slideUp(deleteElement);
    }
  }
});
</script-->
<script type="text/javascript">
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
  // Initialize repeater.js
  $('.multiple-repeater').repeater({
    show: function () {
      $(this).slideDown();
    },
    hide: function (deleteElement) {
      if (confirm('Are you sure you want to delete this element?')) {
        $(this).slideUp(deleteElement);
      }
    },
    // When a new item is added, we dynamically set unique IDs for each field
    create: function() {
      var newRowId = 'repeater-row-' + new Date().getTime(); // Unique ID based on timestamp
      $(this).attr('id', newRowId); // Set unique ID to the row
    }
  });

  // Handle condition dropdown change
  $('.condition-select').on('change', function() {
    var selectedCondition = $(this).val();  // Get the selected condition value
    console.log('Selected condition:', selectedCondition); // For debugging
    
    // Hide all input groups
    $(this).closest('.row').find('.dynamic-input-group').addClass('d-none');
    
    // Show the relevant input group
    $(this).closest('.row').find('.dynamic-input-group[data-condition="' + selectedCondition + '"]').removeClass('d-none');
  });

  // Initialize visibility of condition fields
  $('.condition-select').each(function() {
    var initialCondition = $(this).val();
    $(this).closest('.row').find('.dynamic-input-group[data-condition="' + initialCondition + '"]').removeClass('d-none');
  });
});
</script>
@endsection
