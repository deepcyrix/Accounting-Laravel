@extends('_layouts.portal')

@section('title', $organization->name. ' Settings')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="mb-4">
            <h2 class="mt-1">Billing Invoice Setting</h2>
            <p>All information here will be shown in your Organization's Invoice as headings</p>
          </div>
          <div class="px-3">
            <div class="d-flex py-1 align-items-center mb-3">
              <form id="upload-logo-form" action="{{ route('portal.uploadLogo') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="me-3">
                  <label class="form-label">Upload Business Logo</label>
                  <input type="file" class="form-control" name="logo" id="logo" accept="image/*" required>
                  <small class="text-muted">Kindly upload a PNG file with no background for your logo</small>
                </div>
              </form>

              <div class="logo-preview">
                @if($organization->logo)
                  {{-- avatar avatar-xl --}}
                  <img class="" id="attachment-img-tag" src="{{ getSftpFile($organization->logo) }}" height="40" width="auto">
                @else
                  <a href="javascript::void(0);"><img src="https://via.placeholder.com/300x112/cfd2d5/fff?text=No+Image+Uploaded"></a>
                @endif
              </div>
            </div>

            <div class="d-flex py-1 align-items-center mb-3">
              <form id="upload-icon-form" action="{{ route('portal.uploadIcon') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="me-3">
                  <label class="form-label">Upload Business Icon</label>
                  <input type="file" class="form-control" name="icon" id="icon" accept="image/*" required>
                  <small class="text-muted">Kindly upload a PNG file with no background for your icon</small>
                </div>
              </form>

              <div class="icon-preview">
                @if($organization->icon_logo)
                  <img class="avatar avatar-lg" id="icon-attachment-img-tag" src="{{ getSftpFile($organization->icon_logo) }}" height="40">
                @else
                  <a href="javascript::void(0);"><img src="https://via.placeholder.com/112/cfd2d5/fff?text=No+Image+Uploaded"></a>
                @endif
              </div>
            </div>
            <h3 class="card-title mt-4 text-primary">Billing Information</h3>
            <form class="row g-3 mb-3" action="{{ route('portal.organization.update', vaultin($organization->id)) }}" method="POST">
              @csrf
              @method('PUT')
              <input type="hidden" name="org_id" value="{{ vaultin($organization->id) }}">

              <div class="col-12 col-md-6 px-3">
                <div class="form-group mb-2">
                  <div class="form-label">Billing Name: </div>
                  <input type="text" class="form-control" placeholder="Billing Name" name="organization_name"
                    value="{{ $organization->name ?? '' }}">
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">TIN No.: </div>
                  <input type="text" class="form-control" placeholder="TIN No." value="{{ $profile->tin ?? '' }}" name="tin">
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Website: </div>
                  <input type="text" class="form-control" placeholder="Website" value="{{ $profile->website ?? '' }}" name="website">
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Billing Email: </div>
                  <input type="text" class="form-control" placeholder="Billing Email"
                    value="{{ $profile->email ?? '' }}" name="email">
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Company Contact No.:</div>
                  <input type="text" class="form-control" placeholder="Company Contact No."
                    value="{{ $profile->telephone ?? '' }}" name="contact_number">
                </div>
              </div>
              {{-- If Billing Address is Philippines --}}
              <div class="col-12 col-md-6 px-3">
                <div class="form-group mb-2">
                  <div class="form-label">Line 1: </div>
                  <input type="text" class="form-control" placeholder="Line One" name="line_one" value="{{ $primaryAddress?->line }}">
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Line 2: </div>
                  <input type="text" class="form-control" placeholder="Line Two" name="line_two" value="{{ $primaryAddress?->line2 }}">
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Country: </div>
                  <select class="form-select" name="country" id="country">
                    <option disabled @selected(! $hasAddress)> --SELECT COUNTRY-- </option>
                    @foreach ($countries as $country)
                    <option value="{{ $country }}" @selected($hasAddress && $primaryAddress?->country == $country)>{{
                      $country }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Region: </div>
                  <select class="form-select" name="region" id="region">
                    <option disabled @selected(! $hasAddress)> --SELECT REGION-- </option>
                    @if ($hasAddress)
                    @foreach ($regions as $region)
                    <option value="{{ $region['name'] }}" @selected($hasAddress && $primaryAddress?->
                      region == $region['name'])> {{ $region['name'] }} </option>
                    @endforeach
                    @endif
                  </select>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">City: </div>
                  <select class="form-select" name="city" id="city">
                    <option disabled @selected(! $hasAddress)> --SELECT CITY-- </option>
                    @if ($hasAddress)
                    @foreach ($cities as $city)
                    <option value="{{ $city['name'] }}" id="city-option" @selected($hasAddress && $primaryAddress?->city
                      == $city['name'])> {{ $city['name'] }} </option>
                    @endforeach
                    @endif
                  </select>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Zip: </div>
                  <input type="text" name="zip" class="form-control" placeholder="Zip code"
                    value="{{ $primaryAddress?->zip ?? '' }}">
                </div>
                @can('update organizations')
                <div class="card-footer bg-transparent mt-auto">
                  <div class="btn-list justify-content-end">
                    <input type="submit" value="Update" class="btn btn-primary">
                  </div>
                </div>
                @endcan
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $("#country").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
  $("#region").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
  $("#city").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  $('#country').change(function () {
    var name = this.value
    var region = $('#region')
    var city = $('#city')
    $.get(route('api.world.states', name), function (data) {
      region
        .find('option')
        .remove()
        .end()
        .append('<option disabled selected> --SELECT REGION-- </option>')
      city
        .find('option')
        .remove()
        .end()
        .append('<option disabled selected> --SELECT CITY-- </option>')
      data.forEach(element => {
        region.append(
          $('<option></option>').val(element.name).html(element.name)
        )
      });
    })
    // Update Select2 after changing options
    region.trigger('change');
    city.trigger('change');
  })

  $('#region').change(function () {
    var name = this.value
    var country = $('#country').find(':selected').val()
    var city = $('#city')

    $.get(route('api.world.cities', {country: country, state: name}), function (data) {
      city
        .find('option')
        .remove()
        .end()
        .append('<option disabled selected> --SELECT CITY-- </option>')
      data.forEach(element => {
        city.append(
          $('<option></option>').val(element.name).html(element.name)
        )
      });
    });

    // Update Select2 after changing options
    city.trigger('change');
  });

  ;
</script>


<script>
  $(document).ready(function() {
    // AJAX for logo upload
    $('#logo').change(function() {
      var formData = new FormData($('#upload-logo-form')[0]);

      $.ajax({
        url: $('#upload-logo-form').attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          if(response.success) {
            $('.logo-preview img').attr('src', response.path);
            Swal.fire({
              icon: 'success',
              title: 'Upload Successful',
              text: 'The logo was uploaded successfully.'
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Upload Failed',
              text: 'Logo file not uploaded'
            });
          }
        },
        error: function(xhr, status, error) {
          Swal.fire({
            icon: 'error',
            title: 'Upload Failed',
            text: 'An error occurred while uploading the logo.'
          });
        }
      });
    });

    // AJAX for icon upload
    $('#icon').change(function() {
      var formData = new FormData($('#upload-icon-form')[0]);

      $.ajax({
        url: $('#upload-icon-form').attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          if (response.success) {
            $('.icon-preview img').attr('src', response.path);
            Swal.fire({
              icon: 'success',
              title: 'Upload Successful',
              text: 'The icon was uploaded successfully.'
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Upload Failed',
              text: 'Icon file not uploaded'
            });
          }
        },
        error: function(xhr, status, error) {
          Swal.fire({
            icon: 'error',
            title: 'Upload Failed',
            text: 'An error occurred while uploading the icon.'
          });
        }
      });
    });
  });
</script>

@endsection
