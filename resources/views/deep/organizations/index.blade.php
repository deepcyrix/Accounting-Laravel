@extends('_layouts.deep')

@section('title', 'Organizations')

@section('vendor-styles')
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
      <a data-bs-toggle="offcanvas" href="#add-org" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-building-skyscraper icon"></i>
        Add Organization
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  @widget('org_widget')
  <div id="tag_container">
    @include('deep.organizations.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('deep.organizations.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Organization'])

<div class="modal fade scroll-out align-top" id="entity-profile" tabindex="-1" role="dialog" aria-labelledby="overlayInviteUsersLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable short">
      <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="overlayInviteUsersLabel"><i class="ti ti-map-pins icon"></i> Organization Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      <form class="needs-validation" id="modal-form" novalidate
        action=""
        method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="modal-body">
          <div class="scroll-track-visible">
            <div class="row">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Tin</label>
                  <input type="text" id="tin-mask" class="form-control" name="tin" placeholder="TIN">
            </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Website</label>
                  <input type="text" class="form-control" name="website" placeholder="Website Name">
          </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Email</label>
                  <input type="email" class="form-control" name="email" placeholder="Email" required>
                  <div class="valid-feedback">
                    Looks good!
        </div>
                  <div class="invalid-feedback">
                    Please enter valid email
      </div>
  </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Telephone</label>
                  <input type="text" class="form-control" name="telephone" placeholder="Telephone">
              </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="form-submit-btn">Save</button>
      </div>
      </form>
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
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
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
          <label class="form-label">Industry</label>
          <select class="basic tblr-input-round" name="industry_id" id="industry_id">
            <option selected></option>
            @foreach($industries as $item)
              <option value="{{$item->id}}">{{$item->name}}</option>
            @endforeach
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select industry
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
        <div class="mb-3">
          <label class="form-label">Primary Currency</label>
          <select class="basic tblr-input-round" name="currency_id" id="currency_id">
            <option selected></option>
            @foreach($currencies as $currency)
              <option value="{{$currency->id}}">{{$currency->country_symbol}}</option>
            @endforeach
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select primary currency
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Secondary Currency</label>
          <select class="basic tblr-input-round" name="other_currency_id" id="other_currency_id">
            <option selected></option>
            @foreach($currencies as $currency)
              <option value="{{$currency->id}}">{{$currency->country_symbol}}</option>
            @endforeach
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select secondary currency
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
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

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
  $("#industry_id").select2({
    placeholder: "Select Industry",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#add-org')
  });
  $("#currency_id").select2({
    placeholder: "Select Primary Currency",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#add-org')
  });
  $("#other_currency_id").select2({
    placeholder: "Select Secondary Currency",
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

    var logostyle = 'background-image: url(' + '{{ config('solarflow.primecc_url') }}' + '/doi/assets/branding/fw-logo-icon.png)';
    offcanvas.find('#logo-span').attr('style', logostyle);
    offcanvas.find('#logo-span2').attr('style', logostyle);
    offcanvas.find('#platform-select').val('').trigger('change');
    offcanvas.find('#form-submit-btn').text('SAVE');

    //Clears out the whole inputs in the form
    offcanvas.find('#org-type').val('').trigger('change');
    offcanvas.find('#industry_id').val('').trigger('change');
    offcanvas.find('#currency_id').val('').trigger('change');
    offcanvas.find('#other_currency_id').val('').trigger('change');
    offcanvas.find('#org-status').val('').trigger('change');
    offcanvas.find('#platform-select').val('').trigger('change');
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
        var logostyle = 'background-image: url(' + '{{ config('solarflow.primecc_url') }}' + '/storage/' + data[0].logo + ')';
      } else {
        var logostyle = 'background-image: url(' + '{{ config('solarflow.primecc_url') }}' + '/doi/assets/branding/fw-logo-icon.png)';
      }
      offcanvas.find('#logo-span').attr('style', logostyle);

      if(data[0].icon_logo && data[0].icon_uuid){
        var logostyle2 = 'background-image: url(' + '{{ config('solarflow.primecc_url') }}' + '/storage/' + data[0].icon_logo + ')';
      } else {
        var logostyle2 = 'background-image: url(' + '{{ config('solarflow.primecc_url') }}' + '/doi/assets/branding/fw-logo-icon.png)';
      }
      offcanvas.find('#logo-span2').attr('style', logostyle2);
      offcanvas.find('input[name="name"]').val(data[0].name);

      offcanvas.find('#org-type').val(data[0].type).trigger('change');
      offcanvas.find('#industry_id').val(data[0].industry_id).trigger('change');
      offcanvas.find('#currency_id').val(data[0].industry_id).trigger('change');
      offcanvas.find('#other_currency_id').val(data[0].industry_id).trigger('change');
      offcanvas.find('#org-status').val(data[0].status).trigger('change');
      offcanvas.find('#platform-select').val(data[1]).trigger('change');
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>

<!--Org Profile-->
<script>
  $(document).on('click', '.profile-record', function () {
    var org_id = $(this).data('id');
    var url = route('deep.org-profile.store',org_id);
    var offcanvas = $('#modal-form');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    //Clears out the whole inputs in the form
    $('#modal-form')[0].reset();
    $(':input','#modal-form')
      .not(':button, :submit, :reset, :hidden')
      .val('');
  });
</script>

<script>
  $(document).on('click', '.profile-update-record', function () {
    var id = $(this).data('id');
    var cipher = $(this).data('cipher');
    var url = route('deep.org-profile.update',[cipher,id]);
    var offcanvas = $('#modal-form');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('deep.org-profile.edit', [cipher,id]), function (data) {
      offcanvas.find('input[name="tin"]').val(data.tin);
      offcanvas.find('input[name="website"]').val(data.website);
      offcanvas.find('input[name="email"]').val(data.email);
      offcanvas.find('input[name="telephone"]').val(data.telephone);
    });
  });
</script>

<script>
  var tinMask = IMask(
    document.getElementById('tin-mask'), {
      mask: '000-000-000'
  });
</script>
@endsection
