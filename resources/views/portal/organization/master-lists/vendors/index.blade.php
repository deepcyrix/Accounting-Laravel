@extends('_layouts.portal')

@section('title','Vendors')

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
          @cannot('list vendors')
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
          @can('list vendors')
          {{-- <h2 class="mt-1 mb-4">Customers</h2> --}}
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                @can('create vendors')
                  <a class="store-vendor btn btn-primary store-record me-2" data-bs-toggle="modal" data-bs-target="#modal-vendor-create"
                  href="#">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                @endcan
                @can('import vendors')
                  <a data-bs-toggle="modal" data-bs-target="#entity-import"
                  class="btn btn-outline-primary me-2">
                    Import
                  </a>
                @endcan
                @canany(['delete vendors','restore vendors','permanent-delete vendors'])
                  <a id="archive-btn" href="{{ route('portal.vendors.archives') }}" id="archive-btn" class="btn btn-outline-primary me-2" data-bs-toggle="tooltip" data-bs-placement="left" title="Go to Archived List">
                    <i class="ti ti-archive icon mx-0"></i>
                  </a>
                @endcanany
                @include('_partials.drop-actions', [
                  'xlxs' => '#entity-export'
                ])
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
                      <div class="fw-bold fs-4">120 <span class="subheader">Vendors</span></div>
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
            <div class="col-sm-6 col-lg-2 mb-2">
              <a href="#" class="card card-sm p-0">
                <div class="card-body p-2">
                  <div class="row align-items-center">
                    <div class="col-auto ps-2">
                      <span class="avatar avatar-xs fs-3 bg-blue-lt"><i class="ti ti-building-skyscraper"></i></span>
                    </div>
                    <div class="col">
                      <div class="fw-bold fs-4">102 <span class="subheader">Corporate</span></div>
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
                      <span class="avatar avatar-xs fs-3 bg-cyan-lt"><i class="ti ti-user"></i></span>
                    </div>
                    <div class="col">
                      <div class="fw-bold fs-4">18 <span class="subheader">Individual</span></div>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          </div-->
          <div id="tag_container">
            @include('portal.organization.master-lists.vendors.table')
          </div>
          @endcan
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.vendor-create')
@include('_partials.modals.batch-delete', ['url' => route('portal.vendors.batchDelete')])
@include('_partials.modals.export', ['url' => route('portal.vendors.export')])
@include('_partials.modals.delete', ['entity' => 'Vendor'])
<input type="hidden" id="hidden-region">
<input type="hidden" id="hidden-city">

<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('portal.vendors.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-3">
          <h3 class="text-start mt-1">Import to Vendor </h4>
          <div class="modal-body py-0 mt-3">
            <h4 class="text-start">Import Guidelines:</h4>
            <div class="d-flex guide-1 text-start mt-3">
              <span class="me-1">1.</span>
              <span>Ensure that your import file adheres to the correct format. To assist you, you may download our sample import file for comparison or directly input your data into the provided template.</span>
            </div>
            <div class="alert alert-important bg-warning-lt mt-3">
              <div class="d-flex">
                <div class="me-1">
                <i class="ti ti-alert-triangle icon text-yellow"></i>
                </div>
                <div class="text-start text-muted">
                  Note: If the import file is in incorrect format, it may result in data corruption or processing errors, leading to inaccurate information in your account.
                </div>
              </div>
            </div>
            <a class="btn btn-primary w-50 my-3" href="{{ asset('doi/import-templates/Sample-Vendor-Template.xlsx') }}" download="Sample-Vendor-Template.xlsx">Download Template</a>
            <div class="input-group custom-file-button py-3 px-4">
              <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
              <input type="file" class="form-control rounded-end" name="importfile" id="inputGroupFile">
              <small class="text-muted form-text text-center w-100">Please upload a file less than 30 MB. Supported File Formats: XLS, XLSX</small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-primary w-100" data-bs-dismiss="modal">
                  <i class="ti ti-file-import me-1"></i> Upload
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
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
          <h3 class="text-start mt-1">Deactivate Vendor </h4>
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
          <h3 class="text-start mt-1">Activate Vendor </h4>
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

<script>
  // Modal related
  $(document).on('change', '#vendor-type', function() {
    const vendorType = $(this).val();

    // Set 'required' property and toggle visibility based on vendorType
    $('#first_name, #last_name').prop('required', vendorType === 'ind');
    $('.ind-div').toggle(vendorType === 'ind');

    $('#company_name').prop('required', vendorType === 'corp');
    $('#corp-div').toggle(vendorType === 'corp');

    $('#info-corp').toggle(vendorType== 'corp');
    $('#info-ind').toggle(vendorType== 'ind');

    var tin_html = $('.tin_html').html();
    $('#tin-ind').html('');
    $('#tin-corp').html('');
    if (vendorType === 'ind') {
      $('#tin-ind').append(tin_html);
    }
    else if (vendorType === 'corp') {
      $('#tin-corp').append(tin_html);
    }

    // Adjust the class of #tin-div based on customerType
    $('#tin-ind').toggleClass('col-lg-6', vendorType !== 'ind');
    $('#tin-corp').toggleClass('col-lg-12', vendorType === 'corp');

    $('#tin-ind').toggle(vendorType== 'ind')
    $('#tin-corp').toggle(vendorType== 'corp')

  });

  $(document).on('click', '.store-vendor', function() {
    var url = route('{{ userSide() }}' + '.vendors.store');
    var modal = $('#modal-vendor-create');
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name=_method]').val('POST');
    modal.find('.modal-title').text('Create Vendor with Address');
    modal.find('#form-submit-btn').text('Create Vendor');
    modal.find('#vendor-type').val('ind').trigger('change');

    //Clears out the whole inputs in the form
    $(':input', '#modal-vendor-create')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);

    $('#country').val(null).trigger('change');
    $('#hidden-region').val('');
    $('#hidden-city').val('');
  });

  $(document).on('click', '.update-vendorx', function() {
    var vendor_id = $(this).data('id');
    var url = route('{{ userSide() }}' + '.vendors.update',vendor_id);
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name=_method]').val('PATCH');

    // Remove or update the vendor_edit_id input
    form.find('input[name="vendor_edit_id"]').remove();
    var hiddenInput = $('<input>').attr({
      type: 'hidden',
      name: 'vendor_edit_id',
      value: vendor_id
    });
    form.append(hiddenInput);

    var modal = $('#modal-vendor-create');
    modal.find('.modal-title').text('Update Vendor Details');
    modal.find('#form-submit-btn').text('Update Vendor');


    $.get(route('vendor.fetch', vendor_id), function(data) {
      var vendorType = (data.vendor.company_name && data.vendor.first_name == null) ? 'corp' : 'ind';
      modal.find('#vendor-type').val(vendorType).trigger('change');

      if (vendorType === 'corp') {
        modal.find('#company_name').val(data.vendor.company_name);
      } else {
        modal.find('#first_name').val(data.vendor.first_name);
        modal.find('#middle_name').val(data.vendor.middle_name);
        modal.find('#last_name').val(data.vendor.last_name);
      }

      modal.find('input[name="tin"]').val(data.vendor.tin);
      modal.find('#email_address').val(data.vendor.email);
      modal.find('#contact_num').val(data.vendor.contact_num);
      modal.find('#line').val(data.vendor.line);
      // modal.find('#city').val(data.vendor.city);
      // modal.find('#region').val(data.vendor.region);
      setTimeout(function() {
        modal.find('#country').val(data.vendor.country).trigger('change');
      }, 500);
      $('#hidden-region').val(data.vendor.region);
      $('#hidden-city').val(data.vendor.city);
      modal.find('#zip').val(data.vendor.zip);
    });
  });

  // $(document).on('click','#form-submit-btn', function(){
  //   window.location.reload();
  // });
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
