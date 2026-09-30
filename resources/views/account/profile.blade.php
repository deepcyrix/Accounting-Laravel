@extends('_layouts.' . userside())

@section('title', 'Account Profile')

@section('page-styles')
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }

  .profile-photo {
    display: inline-flex;
    cursor: pointer;
    border-radius: 50%;
  }
  .profile-photo-circle {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 96px;
    height: 96px;
    border-radius: 50%;
    background: var(--tblr-bg-surface-secondary, #f5f7fb);
    box-shadow: 0 0 0 3px transparent, 0 1px 3px rgba(0, 0, 0, 0.08);
    transition: box-shadow 0.15s ease;
  }
  .profile-photo:hover .profile-photo-circle,
  .profile-photo.dragover .profile-photo-circle,
  .profile-photo:focus-visible .profile-photo-circle {
    box-shadow: 0 0 0 3px rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.25), 0 1px 3px rgba(0, 0, 0, 0.08);
  }
  .profile-photo:focus,
  .profile-photo:focus-visible {
    outline: none;
  }
  .profile-photo-img {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
  }
  .profile-photo-initials {
    width: 96px;
    height: 96px;
    font-size: 1.6rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .profile-photo-camera {
    position: absolute;
    right: -2px;
    bottom: -2px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: var(--tblr-primary, #206bc4);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    border: 2px solid var(--tblr-bg-surface, #fff);
    transition: transform 0.15s ease;
    cursor: pointer;
  }
  .profile-photo:hover .profile-photo-camera,
  .profile-photo.dragover .profile-photo-camera {
    transform: scale(1.12);
  }
  .dropzone-note {
    font-size: 0.78rem;
    color: var(--tblr-secondary, #7e8592);
    margin-top: 0.5rem;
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
              <div class="row g-3 mb-3 align-items-start">
                <div class="col-12 col-md-6 col-lg-5">
                  <label class="form-label fw-semibold" for="avatar">Profile image</label>
                  <form id="upload-avatar-form" action="{{ route('account.uploadAvatar') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="profile-photo" id="avatar-dropzone" role="button" tabindex="0"
                      aria-label="Upload profile image" title="Upload or change photo">
                      <input type="file" class="d-none" name="avatar" id="avatar" accept="image/*">
                      <div class="profile-photo-circle">
                        <span class="avatar avatar-xl profile-photo-initials @if(auser()->avatar) d-none @endif"
                          id="avatar-initials">{{ auser()->initialName() }}</span>
                        <img class="profile-photo-img @unless(auser()->avatar) d-none @endunless"
                          id="attachment-img-tag"
                          @if(auser()->avatar) src="{{ getSftpStaticFile(auser()->avatar) }}" @endif
                          alt="Profile image">
                        <span class="profile-photo-camera"><i class="ti ti-camera"></i></span>
                      </div>
                    </div>
                  </form>
                  <div class="dropzone-note">Allowed JPG, GIF or PNG. Max size of 1MB.</div>
                </div>
              </div>
          <form class="needs-validation" id="update-form" novalidate method="POST" action="{{route('user-profile-information.update')}}" enctype="multipart/form-data">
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
                  placeholder="Position" value="{{ $bio?->position }}" required>
                  @include('_partials.validation', [
                  'invalid' => 'position required'
                ])
              </div>
              <div class="col-md">
                <div class="form-label">Birthday: </div>
                <div class="input-icon">
                  <input type="date" class="form-control @error('birthday') is-invalid @enderror" name="birthday" placeholder="2000-01-01" value="{{ auser()->birthday? date('Y-m-d', strtotime(auser()->birthday)):'' }}"/>
                </div>
                @include('_partials.validation', [
                  'invalid' => 'birthday required'
                ])
              </div>
              <h3 class="card-title mt-4 text-primary">Contact Information</h3>
              <div class="row mb-2">
                <div class="col-md">
                  <label class="form-label">Phone <small class="text-muted"></small></label>
                  <input type="text" id="phone-mask" class="form-control" name="phone"
                    placeholder="Phone Number" value="{{ auser()->phone }}">
                    @include('_partials.validation', [
                      'invalid' => 'phone number required'
                    ])
                </div>
                <div class="col-md mb-2">
                  <div class="form-label required">Email: </div>
                  <input type="email" name="email" placeholder="Email Address" class="form-control" value="{{ auser()->email }}" required>
                  @if(session()->has('await_email'))
                  <small class="text-warning">Pending email change: {{ session('await_email') }}</small>
                  @endif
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
                <button type="submit" class="btn btn-primary" id="btn-submit">
                  Update
                </button>
                <button type="button" class="btn btn-primary" id="btn-modal" data-bs-toggle="modal" data-bs-target="#email-info">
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
<div class="modal modal-blur fade" id="email-info" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body text-center py-4">
        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
        <h1 class="text-primary"><i class="ti ti-info-circle"></i></h1>
        <h3>Are you sure?</h3>
        <div class="text-muted">Updating your email will proceed to a process. Are you sure you want to continue?</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col"><button href="#" class="btn btn-primary w-100" data-bs-dismiss="modal" id="submit-wemail">
                Proceed
              </button></div>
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
@include('_partials.validation-js')
<script>
  $(document).ready(function() {
    var stagedAvatar = null;
    var avatarObjectUrl = null;
    var uploading = false;
    var updateForm = document.getElementById('update-form');

    function showAlertSuccess(message) {
      var alert = document.getElementById('alert-success');
      if (!alert) return;
      alert.classList.remove('d-none');
      alert.classList.remove('fade-out');
      document.getElementById('success-msg').innerHTML = message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
    }

    function showAlertError(message) {
      var errorToast = `
        <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert">
          <div class="d-flex">
            <div class="me-1">
              <i class="ti ti-alert-circle icon"></i>
            </div>
            <div class="error-msg">
              ${message}
            </div>
          </div>
          <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
      `;
      $('#alert-con').append(errorToast);
    }

    function stageAvatar() {
      var input = document.getElementById('avatar');
      if (!input) return;
      var file = input.files && input.files[0];
      if (!file) return;

      stagedAvatar = file;
      if (avatarObjectUrl) {
        URL.revokeObjectURL(avatarObjectUrl);
      }
      avatarObjectUrl = URL.createObjectURL(file);

      $('#attachment-img-tag').attr('src', avatarObjectUrl).removeClass('d-none');
      $('#avatar-initials').addClass('d-none');
    }

    (function setupDropzone() {
      var zone = document.getElementById('avatar-dropzone');
      var input = document.getElementById('avatar');
      if (!zone || !input) return;

      zone.addEventListener('click', function(e) {
        if (uploading) return;
        if (e.target.closest('.profile-photo-camera')) {
          input.click();
        }
      });

      zone.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          if (!uploading) input.click();
        }
      });

      zone.addEventListener('dragover', function(e) {
        e.preventDefault();
        if (!uploading) zone.classList.add('dragover');
      });

      zone.addEventListener('dragleave', function() {
        zone.classList.remove('dragover');
      });

      zone.addEventListener('drop', function(e) {
        e.preventDefault();
        zone.classList.remove('dragover');
        if (uploading) return;
        if (e.dataTransfer.files && e.dataTransfer.files.length) {
          input.files = e.dataTransfer.files;
          stageAvatar();
        }
      });
    })();

    $('#avatar').on('change', stageAvatar);

    function uploadAvatar() {
      return new Promise(function(resolve, reject) {
        $.ajax({
          url: $('#upload-avatar-form').attr('action'),
          type: 'POST',
          data: new FormData($('#upload-avatar-form')[0]),
          processData: false,
          contentType: false,
          success: function(response) {
            if (response.success) {
              $('#attachment-img-tag').attr('src', response.path).removeClass('d-none');
              $('#avatar-initials').addClass('d-none');
              stagedAvatar = null;
              showAlertSuccess('Profile avatar was uploaded successfully.');
              resolve(response);
            } else {
              showAlertError('Profile avatar not uploaded');
              reject(new Error('Profile avatar not uploaded'));
            }
          },
          error: function() {
            showAlertError('An error occurred while uploading the avatar.');
            reject(new Error('Upload failed'));
          }
        });
      });
    }

    function uploadStagedThen(proceed) {
      uploading = true;
      uploadAvatar().then(function() {
        uploading = false;
        proceed();
      }).catch(function() {
        uploading = false;
      });
    }

    $('#btn-submit').on('click', function(e) {
      if (uploading) {
        e.preventDefault();
        return;
      }
      if (!stagedAvatar) return;
      if (!updateForm.checkValidity()) return;

      e.preventDefault();
      var btn = this;
      uploadStagedThen(function() {
        if (typeof updateForm.requestSubmit === 'function') {
          updateForm.requestSubmit(btn);
        } else {
          updateForm.submit();
        }
      });
    });

    $('#submit-wemail').on('click', function() {
      if (uploading) return;

      function proceed() {
        updateForm.dispatchEvent(new Event('submit'));
      }

      if (!stagedAvatar) {
        proceed();
        return;
      }
      if (!updateForm.checkValidity()) {
        proceed();
        return;
      }
      uploadStagedThen(proceed);
    });
  });
</script>
<script>
  var phoneMask = IMask(
    document.getElementById('phone-mask'), {
      mask: '+{63}(000)000-00-00'
    });
</script>
<script>
    // Function to check if the email is updated
    function checkEmailUpdate() {
    var currentEmail = "{{auser()->email}}";
    var inputEmail = $('input[name="email"]').val();

    if (inputEmail !== currentEmail) {
      $("#btn-modal").show();
      $("#btn-submit").hide();
    } else {
      $("#btn-modal").hide();
      $("#btn-submit").show();
    }
  }

  // Attach the checkEmailUpdate function to the email input change event
  $('input[name="email"]').on('input', function () {
    checkEmailUpdate();
  });

  // Check the email status on page load
  checkEmailUpdate();
</script>
@endsection
