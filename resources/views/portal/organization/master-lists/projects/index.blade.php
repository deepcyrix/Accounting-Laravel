@extends('_layouts.portal')

@section('title',' Projects')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/components/table-scroll.css')}}">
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
                @canany(['batch-delete projects', 'export projects'])
                  @include('_partials.drop-actions', [])
                @endcanany
                
              </div>
            </div>
          </div>
          <!--div id="masterlist-stats" class="row mb-1">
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
          </div-->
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
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
<script type="text/javascript">
  $('.customerselect').select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select..",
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
@endsection
