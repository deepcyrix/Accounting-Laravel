@extends('_layouts.' . userside())

@section('title', 'Account Profile')

@section('page-styles')
@endsection

@section('content')
{{-- <div class="page-body"> --}}
  <div class="container-fluid">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('account.partials.settings-sidemenu')
        </div>
        <div class="col d-flex flex-column">
          <div class="card-body">
            <h2 class="mt-1 mb-4">My Account</h2>
              <div class="d-flex py-1 align-items-center">
                @if(auser()->avatar)
                  <img class="avatar avatar-xl me-3"
                  id="attachment-img-tag"
                  src="{{ getSftpFile(auser()->avatar) }}"
                  height="40" width="40">
                @else
                  <span class="avatar avatar-xl me-3"
                  id="attachment-avatar-tag">{{ auser()->initialName() }}</span>
                @endif
              <div>
                <form id="upload-avatar-form" class="needs-validation" novalidate action="{{ route('account.uploadAvatar') }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="me-3">
                    <label class="form-label">Upload your profile image</label>
                    <input type="file" class="form-control" name="avatar" id="avatar" accept="image/*" required>
                    <small class="text-muted">Allowed JPG, GIF or PNG. Max size of 1MB</small>
                  </div>
                </form>
                <div class="text-center" id="loader" style="display: none;">
                  <div class="spinner-grow text-blue" role="status"></div>
                </div>
                </div>
              </div>
          <form class="needs-validation" novalidate method="POST" action="{{route('user-profile-information.update')}}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <h3 class="card-title mt-4 text-primary">Profile Information</h3>
            <div class="row g-3 mb-3">
              <div class="col-md">
                <div class="form-label required">First Name: </div>
                <input type="text" class="form-control" name="first_name" placeholder="First Name" value="{{auser()->first_name}}" required>
                @include('_partials.validation', [
                  'invalid' => 'first name required'
                ])
              </div>
              <div class="col-md">
                <div class="form-label">Middle Name: </div>
                <input type="text" class="form-control" name="middle_name" placeholder="Middle Name" value="{{auser()->middle_name}}">
                @include('_partials.validation', [
                  'invalid' => 'middle name required'
                ])
              </div>
              <div class="col-md">
                <div class="form-label required">Last Name: </div>
                <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="{{auser()->last_name}}" required>
                @include('_partials.validation', [
                  'invalid' => 'last name required'
                ])
              </div>
              <div class="col-md">
                <div class="form-label">Suffix: </div>
                <input type="text" class="form-control" name="suffix" placeholder="Suffix" value="{{auser()->suffix}}">
                @include('_partials.validation', [
                  'invalid' => 'suffix required'
                ])
              </div>
            </div>
            <div class="row mt-3 mb-3">
              <div class="col-md">
                <label class="form-label required">Position</label>
                <input type="text" class="form-control" name="bio"
                  placeholder="Position" value="{{auser()->bio}}" required>
                  @include('_partials.validation', [
                  'invalid' => 'position required'
                ])
              </div>
              <div class="col-md">
                <div class="form-label required">Birthday: </div>
                <div class="input-icon">
                  <input type="date" class="form-control @error('birthday') is-invalid @enderror" name="birthday"
                    placeholder="2000-01-01" value="{{ date('Y-m-d', strtotime(auser()->birthday)) }}" required/>
                </div>
                @include('_partials.validation', [
                  'invalid' => 'birthday required'
                ])
              </div>
              <h3 class="card-title mt-4 text-primary">Contact Information</h3>
              <div class="row mb-2">
                <div class="col-md">
                  <label class="form-label required">Phone <small class="text-muted"></small></label>
                  <input type="text" id="phone-mask" class="form-control" name="phone"
                    placeholder="Phone Number" value="{{auser()->phone}}" required>
                    @include('_partials.validation', [
                      'invalid' => 'phone number required'
                    ])
                </div>
                <div class="col-md mb-2">
                  <div class="form-label required">Email: </div>
                  <input type="email" name="email" placeholder="Email Address" class="form-control" value="{{auser()->email}}" required>
                  @error('email')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                  @include('_partials.validation', [
                    'invalid' => 'email address required'
                  ])
                </div>
              </div>
            </div>
            <div class="card-footer bg-transparent mt-auto">
              <div class="btn-list justify-content-end">
                <button type="submit" class="btn btn-primary">
                  Update
                </button>
              </div>
            </div>
          </form>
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
@include('_partials.validation-js')
<script>
  $('#avatar').change(function() {
    var formData = new FormData($('#upload-avatar-form')[0]);
    $.ajax({
      url: $('#upload-avatar-form').attr('action'),
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      beforeSend: function ()
      {
        $('#loader').show();
        $('#upload-avatar-form').hide();
      },
      success: function(response) {
        $('#attachment-img-tag').attr('src', response.path);
        if(response.success){
          let alert = document.getElementById("alert-success")
          alert.classList.remove("d-none");
          document.getElementById("success-msg").innerHTML = 'Profile avatar was uploaded successfully.'
          setTimeout(function() {
            alert.classList.add('fade-out');
          }, 1100);
        }
        else{
          var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  Profile avatar not uploaded
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
          `;
          $('#alert-con').append(errorToast);
        }
      },
      complete: function ()
      {
        $('#loader').hide();
        $('#upload-avatar-form').show();
      },
      error: function(xhr, status, error) {
        var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  An error occurred while uploading the avatar.
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
          `;
          $('#alert-con').append(errorToast);
      }
    });
  });
</script>
<script>
  var phoneMask = IMask(
    document.getElementById('phone-mask'), {
      mask: '+{63}(000)000-00-00'
    });
</script>
@endsection
