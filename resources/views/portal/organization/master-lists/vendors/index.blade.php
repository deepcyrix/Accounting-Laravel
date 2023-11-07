@extends('_layouts.portal')

@section('title', $organization->name. ' Vendors')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
</style>
@endsection

@section('header-actions')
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
          {{-- <h2 class="mt-1 mb-4">Customers</h2> --}}
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                <a class="store-vendor btn btn-primary store-record me-2" data-bs-toggle="modal" data-bs-target="#modal-vendor-create"
                  href="#">
                    <i class="ti ti-tag icon"></i>
                  Add Vendor
                </a>
                <a data-bs-toggle="modal" data-bs-target="#entity-import"
                class="btn btn-outline-primary me-2">
                  Import
                </a>
                @include('_partials.drop-actions', [
                  // 'xlxs' => route('portal.master-lists.customers-xlsx')
                ])
              </div>
            </div>
          </div>
          <div id="tag_container">
            @include('portal.organization.master-lists.vendors.table')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.vendor-create')
@include('_partials.modals.batch-delete', ['url' => route('portal.vendors.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Vendor'])
{{-- @include('_partials.modals.vendor-create-nullable') --}}

<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('portal.master-lists.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
            <path d="M5 13v-8a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2h-5.5m-9.5 -2h7m-3 -3l3 3l-3 3"></path>
         </svg>
          <h3>Import a xlsx format file.</h3>
          <div class="modal-body">
            <div class="input-group custom-file-button">
              <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
              <input type="file" class="form-control" name="importfile" id="inputGroupFile">
            </div>
            <small class="text-muted form-text">Please upload file less than 25 MB.</small>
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
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@include('_partials.modals.vendor-create-js')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script>
  $(document).on('click', '.store-vendor', function() {
    var url = route('core.vendors.ajaxStore');
    var modal = $('#modal-create');
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);
    modal.find('.modal-title').text('Create Vendor with Address');
    modal.find('#form-submit-btn').text('Create Vendor');

    //Clears out the whole inputs in the form
    $(':input', '#modal-create')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });

  $(document).on('click', '.update-vendorx', function() {
    var url = route('core.vendors.ajaxUpdate');
    var vendor_id = $(this).data('id');
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);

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


    $.get(route('vendors.getDetails', vendor_id), function(data) {
      var vendorType = (data.vendor.company_name && data.vendor.first_name == null) ? 'corp' : 'ind';
      modal.find('#vendor-type').val(vendorType).trigger('change');

      if (vendorType === 'corp') {
        modal.find('#company_name').val(data.vendor.company_name);
      } else {
        modal.find('#first_name').val(data.vendor.first_name);
        modal.find('#middle_name').val(data.vendor.middle_name);
        modal.find('#last_name').val(data.vendor.last_name);
      }

      modal.find('#tin').val(data.vendor.tin);
      modal.find('#email_address').val(data.vendor.email);
      modal.find('#contact_num').val(data.vendor.contact_num);
      modal.find('#line').val(data.vendor.line);
      modal.find('#city').val(data.vendor.city);
      modal.find('#region').val(data.vendor.region);
      modal.find('#country').val(data.vendor.country);
      modal.find('#zip').val(data.vendor.zip);
    });
  });

  $(document).on('click','#form-submit-btn', function(){
    window.location.reload();
  });
</script>

@endsection
