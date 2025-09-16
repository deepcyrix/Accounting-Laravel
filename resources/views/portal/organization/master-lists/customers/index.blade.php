@extends('_layouts.portal')

@section('title',' Customers')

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
  <div class="alert-container p-0" id="alert-con" >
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
          @cannot('list customers')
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
          @can('list customers')
          {{-- <h2 class="mt-1 mb-4">Customers</h2> --}}
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                @can('create customers')
                  <a class="store-customer btn btn-primary store-record me-2" data-bs-toggle="modal" data-bs-target="#modal-create">
                      <i class="ti ti-plus icon"></i>
                    New
                  </a>
                @endcan
                @can('import customers')
                  <a data-bs-toggle="modal" data-bs-target="#entity-import"
                  class="btn btn-outline-primary me-2">
                    Import
                  </a>
                @endcan
                @canany(['delete customers','restore customers','permanent-delete customers'])
                  <a id="archive-btn" href="{{ route('portal.customers.archives') }}" id="archive-btn" class="btn btn-outline-primary me-2" data-bs-toggle="tooltip" data-bs-placement="left" title="Go to Archived List">
                    <i class="ti ti-archive icon mx-0"></i>
                  </a>
                @endcanany
                @canany(['delete customers','export customers'])
                  @include('_partials.drop-actions', [
                    'xlxs' => '#entity-export'
                  ])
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
                      <div class="fw-bold fs-4">120 <span class="subheader">Customers</span></div>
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
            @include('portal.organization.master-lists.customers.table')
          </div>
          @endcan
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


@section('modals')
@include('_partials.modals.batch-delete', ['url' => route(userSide().'.customers.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Customer'])
@include('_partials.modals.export', ['url' => route('portal.customers.export')])
@include('_partials.modals.customer-create-nullable')
<input type="hidden" id="hidden-region">
<input type="hidden" id="hidden-city">

<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('portal.customers.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-3">
          <h3 class="text-start mt-1">Import to Customer </h4>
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
            <a class="btn btn-primary w-50 my-3" href="{{ asset('doi/import-templates/Sample-Customer-Template.xlsx') }}" download="Sample-Customer-Template.xlsx">Download Template</a>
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
          <h3 class="text-start mt-1">Deactivate Customer </h4>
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
          <h3 class="text-start mt-1">Activate Customer </h4>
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
<script src="{{ asset('doi/js/vendors/regex.js') }}"></script>
{{-- @include('_partials.modals.customer-create-js') --}}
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
  $(document).on('change', '#customer-type', function() {

    const customerType = $(this).val();
    // Set 'required' property and toggle visibility based on customerType
    $('#first_name, #last_name').prop('required', customerType === 'ind');
    $('.ind-div').toggle(customerType === 'ind');

    $('#company_name').prop('required', customerType === 'corp');
    $('#corp-div').toggle(customerType === 'corp');

    $('#info-corp').toggle(customerType== 'corp');
    $('#info-ind').toggle(customerType== 'ind');

    var tin_html = $('.tin_html').html();

    // Adjust the class of #tin-div based on customerType
    $('#tin-ind').toggleClass('col-lg-6', customerType !== 'ind');
    $('#tin-corp').toggleClass('col-lg-12', customerType === 'corp');

    $('#tin-ind').html('');
    $('#tin-corp').html('');
    if (customerType === 'ind') {
      $('#tin-ind').append(tin_html);
    }
    else if (customerType === 'corp') {
      $('#tin-corp').append(tin_html);
    }

    $('#tin-ind').toggle(customerType== 'ind')
    $('#tin-corp').toggle(customerType== 'corp')
  });


  $(document).on('click', '.store-customer', function () {
    var url = route('{{ userSide() }}' + '.customers.store');
    var modal = $('#modal-create');
    var form = $('#create-customer-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name=_method]').val('POST');
    modal.find('.modal-title').text('Create Customer with Address');
    modal.find('#form-submit-btn').text('Create Customer');

    modal.find('#customer-type').val('ind').trigger('change');

    //Clears out the whole inputs in the form
    $(':input','#modal-create')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);

    $('#country').val(null).trigger('change');
    $('#hidden-region').val('');
    $('#hidden-city').val('');
  });

  $(document).on('click', '.update-customerx', function () {
    var cust_id = $(this).data('id');
    var url = route('{{ userSide() }}' + '.customers.update',cust_id);
    var form = $('#create-customer-form');
    form.find('input[name=_method]').val('PATCH');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name="customer_edit_id"]').remove();

    var modal = $('#modal-create');
    modal.find('.modal-title').text('Update Customer Details');
    modal.find('#form-submit-btn').text('Update Customer');

    $.get(route('portal.customers.fetch', cust_id), function (data) {
      var hiddenInput = $('<input>')
        .attr({ type: 'hidden', name: 'customer_edit_id', value: cust_id });
      form.append(hiddenInput);
      if(data.customer.company_name && data.customer.first_name == null) {
        modal.find('#customer-type').val('corp').trigger('change');
        modal.find('#company_name').val(data.customer.company_name);
      } else {
        modal.find('#customer-type').val('ind').trigger('change');
        modal.find('#first_name').val(data.customer.first_name);
        modal.find('#middle_name').val(data.customer.middle_name);
        modal.find('#last_name').val(data.customer.last_name);
      }
      modal.find('input[name="tin"]').val(data.customer.tin);
      modal.find('#email_address').val(data.customer.email);
      modal.find('#contact_num').val(data.customer.contact_num);
      modal.find('#line').val(data.customer.line);
      modal.find('#term-select').val(data.customer.term_id);

      setTimeout(function() {
        modal.find('#country').val(data.customer.country).trigger('change');
      }, 500);
      $('#hidden-region').val(data.customer.region);
      $('#hidden-city').val(data.customer.city);
      modal.find('#zip').val(data.customer.zip);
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
<script>

</script>
@endsection
