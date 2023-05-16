@extends('_layouts.portal')

@section('title', 'Account Profile')

@section('page-styles')
@endsection

@section('content')
{{-- <div class="page-body"> --}}
  <div class="container-xl">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('account.partials.account-settings-sidemenu')
        </div>
        <div class="col d-flex flex-column">
          <div class="card-body">
            <h2 class="mt-1 mb-4">My Account</h2>
              <div class="d-flex py-1 align-items-center">
                @if(auser()->avatar)
                  <img class="avatar avatar-xl me-3" 
                  id="attachment-img-tag" 
                  src="/{{ auser()->avatar }}" 
                  {{-- src="{{route('account.users.retrieve', auser()->uuid) }}"  --}}
                  height="40" width="40">
                @else
                  <span class="avatar avatar-xl me-3"
                  id="attachment-avatar-tag">{{auser()->initialName()}}</span>
                @endif
              <div>
                <form id="upload-avatar-form" action="{{ route('account.uploadAvatar') }}" method="post" enctype="multipart/form-data">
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
                <div class="form-label">First Name: </div>
                <input type="text" class="form-control" name="first_name" placeholder="First Name" value="{{auser()->first_name}}" required>
                @include('_particles.validation', [
                  'invalid' => 'first name required'
                ])
              </div>
              <div class="col-md">
                <div class="form-label">Middle Name: </div>
                <input type="text" class="form-control" name="middle_name" placeholder="Middle Name" value="{{auser()->middle_name}}">
                @include('_particles.validation', [
                  'invalid' => 'middle name required'
                ])
              </div>
              <div class="col-md">
                <div class="form-label">Last Name: </div>
                <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="{{auser()->last_name}}" required>
                @include('_particles.validation', [
                  'invalid' => 'last name required'
                ])
              </div>
              <div class="col-md">
                <div class="form-label">Suffix: </div>
                <input type="text" class="form-control" name="suffix" placeholder="Suffix" value="{{auser()->suffix}}">
                @include('_particles.validation', [
                  'invalid' => 'suffix required'
                ])
              </div>
            </div>
            <div class="row mt-3 mb-3">
              <div class="col-md">
                <label class="form-label">Position</label>
                <input type="text" class="form-control" name="bio"
                  placeholder="Position" value="{{auser()->bio}}" required>
                  @include('_particles.validation', [
                  'invalid' => 'position required'
                ])
              </div>
              <div class="col-md">
                <div class="form-label">Birthday: </div>
                <div class="input-icon">
                  <input class="form-control @error('birthday') is-invalid @enderror" name="birthday"
                    placeholder="2000-01-01" id="datepicker-icon" value="{{auser()->birthday}}" required/>
                    <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                    <i class="ti ti-calendar icon"></i>
                  </span>
                </div>
                @include('_particles.validation', [
                  'invalid' => 'birthday required'
                ])
              </div>
              <h3 class="card-title mt-4 text-primary">Contact Information</h3>
              <div class="row mb-2">
                <div class="col-md">
                  <label class="form-label">Phone <small class="text-muted"></small></label>
                  <input type="text" id="phone-mask" class="form-control" name="phone"
                    placeholder="Phone Number" value="{{auser()->phone}}" required>
                    @include('_particles.validation', [
                      'invalid' => 'phone number required'
                    ])
                </div>
                <div class="col-md mb-2">
                  <div class="form-label">Email: </div>
                  <input type="email" name="email" placeholder="Email Address" class="form-control" value="{{auser()->email}}" required>
                  @error('email')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                  @include('_particles.validation', [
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
<script src="{{ asset('libs/litepicker/dist/litepicker.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
<script>
  // @formatter:off
  document.addEventListener("DOMContentLoaded", function () {
    window.Litepicker && (new Litepicker({
      element: document.getElementById('datepicker-icon'),
      buttonText: {
        previousMonth: `<i class="ti ti-chevron-left icon"></i>`,
        nextMonth: `<i class="ti ti-chevron-right icon"></i>`,
      },
    }));
  });
  // @formatter:on
</script>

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
        Swal.fire({
          icon: response.success? 'success' : 'error',
          title: response.success? 'Upload Successful' : 'Upload Failed',
          text: response.success? 'Profile avatar was uploaded successfully.' : 'Profile avatar not uploaded',
        });
      },
      complete: function ()
      { 
        $('#loader').hide();
        $('#upload-avatar-form').show();
      },
      error: function(xhr, status, error) {
        Swal.fire({
          icon: 'error',
          title: 'Upload Failed',
          text: 'An error occurred while uploading the avatar.',
        });
      }
    });
  });
</script>

{{-- Phone iMask --}}
<script>
  var phoneMask = IMask(
    document.getElementById('phone-mask'), {
      mask: '+{63}(000)000-00-00'
    });
</script>
{{-- <script type="text/javascript">
    function loadPreview(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              $('#attachment-img-tag').attr('src', e.target.result);
              const span = document.querySelector('#attachment-span-tag');
              const img = document.createElement('img');
              img.setAttribute('class','avatar avatar-xl me-3');
              img.setAttribute('height', '40');
              img.setAttribute('width', '40');
              img.src = e.target.result;
              span.replaceWith(img);

          }
          reader.readAsDataURL(input.files[0]);
      }
    }

    $("#avatar").change(function(){
      loadPreview(this);
    });
  </script> --}}
@endsection
