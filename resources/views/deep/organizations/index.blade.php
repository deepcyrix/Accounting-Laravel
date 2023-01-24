@extends('_layouts.deep')

@section('title', 'Organizations')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <a data-bs-toggle="offcanvas" href="#add-org" role="button" aria-controls="offcanvasEnd" 
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-building-skyscraper icon"></i>
        Add Organization
      </a>
      <div class="dropdown">
        <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-command me-1"></i> Bulk Actions
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
            <i class="ti ti-trash me-2"></i> Delete Selected
          </a>
          <a class="dropdown-item" data-bs-target="#batch-approve" data-bs-toggle="modal">
            <i class="ti ti-fingerprint me-2"></i> Approve Selected
          </a>
          <a
              class="dropdown-item"
              data-bs-target="#bulk-export"
              data-bs-toggle="modal"
              id="export_btn"
              >
              <i class="ti ti-file-export me-2"></i> Export as xlxs
          </a>
          <a
              class="dropdown-item"
              data-bs-target="#bulk-export-to-pdf"
              data-bs-toggle="modal"
              id="export_to_pdf_btn"
              >
              <i class="ti ti-file-export me-2"></i> Export as PDF
          </a>
        </div>
      </div>
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  @widget('org_widget')
  <div class="search-categories mb-3">
    <form id="search-model">
      <span class="input-icon">
        <input id="indexSearch" type="text" class="form-control" placeholder="Search…" name="search" value="{{ $search ?? '' }}">
        <span class="input-icon-addon me-3">
          <!-- Download SVG icon from http://tabler-icons.io/i/search -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
        </span>
      </span>
    </form>
  </div>
  <div id="tag_container">
    @include('deep.organizations.table')
  </div>
</div>
@endsection

@section('modals')
<div class="modal modal-blur fade" id="batch-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('deep.organizations.batchDelete') }}" method="POST" enctype="multipart/form-data">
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
<div class="modal modal-blur fade" id="entity-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure?</h3>
          <div class="text-muted">Do you really want to remove this organization? All related data will also be deleted.</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col">
                <a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a>
              </div>
              <div class="col">
                <form id="entity-delete-form" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger w-100">
                    Delete
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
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
            @foreach($platforms as $platform)
              <option value="{{ $platform->id }}">{{ $platform->name }}</option>
            @endforeach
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
                <div class="form-label">Full Logo <i>(Optional)</i></div>
                <input type="file" name="logo" class="form-control" />
                <span>Please upload image less than 5MB.</span>
              </div>
          </div>
        </div>
        <div class="mb-3">
          <div class="d-flex py-1 align-items-center">
            <span id="logo-span2" class="avatar avatar-lg me-2" style="background-image: url({{ asset('doi/assets/branding/fw-logo-icon.png')  }})"></span>
              <div class="flex-fill">
                <div class="form-label">Icon Logo <i>(Optional)</i></div>
                <input type="file" name="icon_logo" class="form-control" />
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
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')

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

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('deep.organizations.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Organization');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    var logostyle = 'background-image: url(https://primecc.test/doi/assets/branding/fw-logo-icon.png)';
    offcanvas.find('#logo-span').attr('style', logostyle);
    offcanvas.find('#logo-span2').attr('style', logostyle);
    offcanvas.find('#platform-select').val('').trigger('change');
    offcanvas.find('#form-submit-btn').text('SAVE');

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
    var org_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('deep.organizations.update', org_id);

    $('#form-title').text('Edit Organization');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('deep.organizations.edit', org_id), function (data) {
      
      if(data[0].logo && data[0].uuid){
        // var logostyle = 'background-image: url(' + route('deep.organizations.retrieve', data[0].uuid) + ')';
        var logostyle = 'background-image: url(https://www.deepofficehub.com/storage/' + data[0].logo + ')';
      } else {
        var logostyle = 'background-image: url(https://primecc.test/doi/assets/branding/fw-logo-icon.png)';
      }
      offcanvas.find('#logo-span').attr('style', logostyle);

      if(data[0].icon_logo && data[0].icon_uuid){
        // var logostyle2 = 'background-image: url(' + route('deep.organizations.retrieveIcon', data[0].icon_uuid) + ')';
        var logostyle2 = 'background-image: url(https://www.deepofficehub.com/storage/' + data[0].icon_logo + ')';
      } else {
        var logostyle2 = 'background-image: url(https://primecc.test/doi/assets/branding/fw-logo-icon.png)';
      }
      offcanvas.find('#logo-span2').attr('style', logostyle2);
      offcanvas.find('input[name="name"]').val(data[0].name);

      offcanvas.find('#org-type').val(data[0].type).trigger('change');
      offcanvas.find('#org-status').val(data[0].status).trigger('change');
      offcanvas.find('#platform-select').val(data[1]).trigger('change');
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>

<script type="text/javascript">
  $('#entity-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-delete-form').attr('action', url);
  });
</script>
@endsection
