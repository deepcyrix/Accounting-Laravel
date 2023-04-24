@extends('_layouts.deep')

@section('title', 'Addresses')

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
      @include('_partials.search-form')
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd" 
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-map icon"></i>
        Add Address
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.addresses.table')
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-map me-1"></i><span id="form-title">Add Address</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Module</label>
          <select class="module-select" name="module" id="mod-type" required>
            <option></option>
            <option value="User">User</option>
            <option value="Organization">Organization</option>
            <option value="Customer">Customer</option>
            <option value="Vendor">Vendor</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select module type
          </div>
        </div>
        <div class="mb-3" id="cust-div" style="display: none;">
          <label class="form-label required">Customers <i>(can select multiple)</i></label>
          <select class="cust-select" id="custselect" name="selentries[]" multiple>
            @foreach($customers as $cust)
              <option value="{{ $cust->id }}">{{ $cust->entry }}</option>
            @endforeach
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter customers name
          </div>
        </div>
        <div class="mb-3" id="vend-div" style="display: none;">
          <label class="form-label required">Vendors <i>(can select multiple)</i></label>
          <select class="vend-select" id="vendselect" name="selentries[]" multiple>
            @foreach($vendors as $vend)
              <option value="{{ $vend->id }}">{{ $vend->entry }}</option>
            @endforeach
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter vendor name
          </div>
        </div>
        <div class="mb-3" id="org-div" style="display: none;">
          <label class="form-label required">Organizations <i>(can select multiple)</i></label>
          <select class="org-select" id="orgselect" name="selentries[]" multiple>
            @foreach($organizations as $org)
              <option value="{{ $org->id }}">{{ $org->name }}</option>
            @endforeach
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter organizations name
          </div>
        </div>
        <div class="mb-3" id="user-div" style="display: none;">
          <label class="form-label required">Users <i>(can select multiple)</i></label>
          <select class="user-select" id="userselect" name="selentries[]" multiple>
            @foreach($users as $user)
              <option value="{{ $user->id }}">{{ $user->full_name }}</option>
            @endforeach
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter users name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Type</label>
          <select class="basic tblr-input-round" name="type" id="address-type" required>
            <option value=""></option>
            <option value="primary">Primary</option>
            <option value="billing">Billing</option>
            <option value="others">Others</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select address type
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Line 1</label>
          <textarea class="form-control" id="line" name="line" placeholder="Write address line 1.." rows="3" required></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter address line 1
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Line 2 (Optional)</label>
          <textarea class="form-control" id="line2" name="line2" placeholder="Write address line 2.." rows="3"></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter address line 2
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">City</label>
          <input type="text" class="form-control" name="city" placeholder="Enter city name" id="validationCity" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter city name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Region</label>
          <input type="text" class="form-control" name="region" placeholder="Enter region name" id="validationRegion" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter region name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Country</label>
          <input type="text" class="form-control" name="country" placeholder="Enter country name" id="validationCountry" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter country name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Zip/Postal Code</label>
          <input type="number" maxlength="7" class="form-control" name="zip" placeholder="Enter zip code" id="validationZip" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter zip code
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

@section('modals')
@include('_partials.batch-delete-modal', ['url' => route('core.addresses.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Address'])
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
@include('_partials.delete-js')

<script type="text/javascript">
  $(".org-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organizations..",
    dropdownParent: $('#entity-add')
  });
  $(".cust-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Customers..",
    dropdownParent: $('#entity-add')
  });
  $(".vend-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Vendors..",
    dropdownParent: $('#entity-add')
  });
  $(".user-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Users..",
    dropdownParent: $('#entity-add')
  });
  $("#address-type").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Type..",
    dropdownParent: $('#entity-add')
  });
  $(".module-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Module..",
    dropdownParent: $('#entity-add')
  });
</script>

{{-- <script>
  $(document).on('change', '#mod-type', function () {
    var modtype = $("#mod-type").val();
    if(modtype == 'User'){
      $('#userselect').prop('required', true);
      $('#user-div').show();
      $('#orgselect').prop('required', false);
      $('#org-div').hide();
      $('#custselect').prop('required', false);
      $('#cust-div').hide();
      $('#vendselect').prop('required', false);
      $('#vend-div').hide();
    } else if(modtype == 'Vendor'){
      $('#userselect').prop('required', false);
      $('#user-div').hide();
      $('#orgselect').prop('required', false);
      $('#org-div').hide();
      $('#custselect').prop('required', false);
      $('#cust-div').hide();
      $('#vendselect').prop('required', true);
      $('#vend-div').show();
    } else if(modtype == 'Customer'){
      $('#userselect').prop('required', false);
      $('#user-div').hide();
      $('#orgselect').prop('required', false);
      $('#org-div').hide();
      $('#custselect').prop('required', true);
      $('#cust-div').show();
      $('#vendselect').prop('required', false);
      $('#vend-div').hide();
    } else {
      $('#userselect').prop('required', false);
      $('#user-div').hide();
      $('#orgselect').prop('required', true);
      $('#org-div').show();
      $('#custselect').prop('required', false);
      $('#cust-div').hide();
      $('#vendselect').prop('required', false);
      $('#vend-div').hide();
    }
  });
</script> --}}
<script>
  $(document).on('change', '#mod-type', function() {
    const modtype = $(this).val();
    $('#userselect').prop('required', modtype === 'User');
    $('#user-div').toggle(modtype === 'User');
    $('#orgselect').prop('required', modtype === 'Organization');
    $('#org-div').toggle(modtype === 'Organization');
    $('#custselect').prop('required', modtype === 'Customer');
    $('#cust-div').toggle(modtype === 'Customer');
    $('#vendselect').prop('required', modtype === 'Vendor');
    $('#vend-div').toggle(modtype === 'Vendor');
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.addresses.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Address');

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
    var offcanvas = $('#offcanvas-form');
    var url = route('core.addresses.update', mod_id);

    $('#form-title').text('Edit Address');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.addresses.edit', mod_id), function (data) {
      offcanvas.find('#line').val(data.line);
      offcanvas.find('#line2').val(data.line2);
      offcanvas.find('input[name="city"]').val(data.city);
      offcanvas.find('input[name="region"]').val(data.region);
      offcanvas.find('input[name="country"]').val(data.country);
      offcanvas.find('input[name="zip"]').val(data.zip);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection