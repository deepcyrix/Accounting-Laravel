@extends('_layouts.portal')

@section('title', $organization->name. ' Settings')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <form action="{{ route('portal.company.refresh') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
          <i class="ti ti-refresh icon"></i>
          Refresh Permissions
        </button>
      </form>
    </div>
  </div>     
@endsection

@section('content')
{{-- <div class="container-fluid">
  My  {{ auser()->organization->name }} permissions:<br><br>
  @foreach(auser()->getAllPermissions() as $perm)
    <li>{{ $perm->name }}</li>
  @endforeach
</div> --}}
  <div class="container-xl">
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
                <form id="upload-logo-form" action="{{ route('portal.uploadLogo') }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="me-3">
                    <label class="form-label">Upload Business Logo</label>
                    <input type="file" class="form-control" name="logo" id="logo" accept="image/*" required>
                    <small class="text-muted">Kindly upload a PNG file with no background for your logo</small>
                  </div>
                </form>

                @if($organization->logo)
                  <img class="avatar avatar-xl" 
                  id="attachment-img-tag" 
                  src="{{ getDynamicFile($organization->logo) }}" 
                  height="40">
                @else
                  <a href="javascript::void(0);"><img src="https://via.placeholder.com/300x112/cfd2d5/fff?text=No+Image+Uploaded"></a>
                @endif

              </div>
              <div class="d-flex py-1 align-items-center mb-3">
                <form id="upload-icon-form" action="{{ route('portal.uploadIcon') }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="me-3">
                    <label class="form-label">Upload Business Icon</label>
                    <input type="file" class="form-control" name="icon" id="icon" accept="image/*" required>
                    <small class="text-muted">Kindly upload a PNG file with no background for your icon</small>
                  </div>
                </form>
                @if($organization->icon_logo)
                  <img class="avatar avatar-xl" 
                  id="attachment-img-tag" 
                  src="{{ getDynamicFile($organization->icon_logo) }}" 
                  height="40">
                @else
                  <a href="javascript::void(0);"><img src="https://via.placeholder.com/112/cfd2d5/fff?text=No+Image+Uploaded"></a>
                @endif
              </div>               
              <h3 class="card-title mt-4 text-primary">Billing Information</h3>
              <div class="row g-3 mb-3">
                <div class="col-12 col-md-6 px-3">
                  <div class="form-group mb-2">
                    <div class="form-label">Billing Name: </div>
                    <input type="text" class="form-control" placeholder="Billing Name" value="{{ $organization->name }}">
                  </div>
                  <div class="form-group mb-2">
                    <div class="form-label">TIN No.: </div>
                    <input type="text" class="form-control" placeholder="TIN No." value="{{ $organization->profile? $organization->profile->tin:'' }}">
                  </div>
                  <div class="form-group mb-2">
                    <div class="form-label">Website: </div>
                    <input type="text" class="form-control" placeholder="Website" value="{{ $organization->profile? $organization->profile->website:'' }}">
                  </div>
                  <div class="form-group mb-2">
                    <div class="form-label">Billing Email: </div>
                    <input type="text" class="form-control" placeholder="Billing Email" value="{{ $organization->profile? $organization->profile->email:'' }}">
                  </div>
                  <div class="form-group mb-2">
                    <div class="form-label">Company Contact No.:</div>
                    <input type="text" class="form-control" placeholder="Company Contact No." value="{{ $organization->profile? $organization->profile->telephone:'' }}">
                  </div>
                </div>

                @if($organization->type == 'foreign')
                  {{-- If Billing Address is Foreign --}}
                  <div class="col-12 col-md-6 px-3">
                    <div class="form-group mb-2">
                      <div class="form-label">Billing Address: </div>
                      <input type="text" class="form-control" placeholder="Billing Address" value="">
                    </div>
                    <div class="form-group mb-2">
                      <div class="form-label">Country: </div>
                      <select class="form-select" >
                        <option value="1">Philippines</option>
                        <option value="2">Canada</option>
                        <option value="3">Macao</option>
                      </select>
                    </div>
                    <div class="form-group mb-2">
                      <div class="form-label">State/City: </div>
                      <select class="form-select" >
                        <option value="1">Angeles</option>
                        <option value="2">Clark</option>
                        <option value="3">Mexico</option>
                      </select>
                    </div>
                  </div>
                @else
                  {{-- If Billing Address is Philippines --}}
                  <div class="col-12 col-md-6 px-3">
                    <div class="form-group mb-2">
                      <div class="form-label">Street Address: </div>
                      <input type="text" class="form-control" placeholder="Street Address" value="">
                    </div>
                    <div class="form-group mb-2">
                      <div class="form-label">Country: </div>
                      <select class="form-select" >
                        <option value="1">Philippines</option>
                        <option value="2">Canada</option>
                        <option value="3">Macao</option>
                      </select>
                    </div>
                    <div class="form-group mb-2">
                      <div class="form-label">Region: </div>
                      <select class="form-select" >
                        <option value="1">Region I</option>
                        <option value="2">Region II</option>
                        <option value="3">Region III</option>
                      </select>
                    </div>
                    <div class="form-group mb-2">
                      <div class="form-label">City: </div>
                      <select class="form-select" >
                        <option value="1">Angeles</option>
                        <option value="2">Clark</option>
                        <option value="3">Mexico</option>
                      </select>
                    </div>
                    <div class="row">
                      <div class="col form-group mb-2">
                        <div class="form-label">Barangay: </div>
                        <select class="form-select" >
                          <option value="1">Poblacion I</option>
                          <option value="2">Poblacion II</option>
                          <option value="3">Poblacion III</option>
                        </select>
                      </div>
                      <div class="col-3 form-group mb-2">
                        <div class="form-label">ZIP: </div>
                        <input type="text" class="form-control" placeholder="ZIP" value="">
                      </div>
                    </div>
                  </div>
                @endif

              </div> 
            </div>
          </div>
          <div class="card-footer bg-transparent mt-auto">
            <div class="btn-list justify-content-end">
              <a href="#" class="btn btn-primary">
                Update
              </a>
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
<script>
  $(document).ready(function() {
    $('#logo').change(function() {
      var formData = new FormData($('#upload-logo-form')[0]);
      $.ajax({
        url: $('#upload-logo-form').attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          Swal.fire({
            icon: response.success? 'success' : 'error',
            title: response.success? 'Upload Successful' : 'Upload Failed',
            text: response.success? 'The logo was uploaded successfully.' : 'Logo file not uploaded',
          });
        },
        error: function(xhr, status, error) {
          Swal.fire({
            icon: 'error',
            title: 'Upload Failed',
            text: 'An error occurred while uploading the logo.',
          });
        }
      });
    });

    $('#icon').change(function() {
      var formData = new FormData($('#upload-icon-form')[0]);

      $.ajax({
        url: '/portal/upload-icon',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          Swal.fire({
            icon: response.success? 'success' : 'error',
            title: response.success? 'Upload Successful' : 'Upload Failed',
            text: response.success? 'The logo was uploaded successfully.' : 'Logo file not uploaded',
          });
        },
        error: function(xhr, status, error) {
          Swal.fire({
            icon: 'error',
            title: 'Upload Failed',
            text: 'An error occurred while uploading the icon logo.',
          });
        }
      });
    });
  });
</script>
@endsection