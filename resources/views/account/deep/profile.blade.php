@extends('_layouts.deep')

@section('title', 'Account Profile')

@section('page-styles')
@include('account.partials.vstyle')
@endsection

@section('content')
<div class="container-xl">
  <div class="row">
    <div class="col-12">
      @include('_layouts.sections.misc.notif-alerts')
      <div class="row">
        <div class="col-md-3 mb-2 mb-md-0">
          @include('account.partials.sidemenu')
        </div>
        <div class="col-md-9 col-12">
          <form class="needs-validation" novalidate method="POST" action="{{route('user-profile-information.update')}}" enctype="multipart/form-data">
          <div class="row">
            <div class="col-12">
              <div class="card border-0 mb-3">
                <div class="card-body">
                  <div class="d-flex py-1 align-items-center">
                  <img class="avatar avatar-xl me-3" id="attachment-img-tag" src="{{ route('account.users.retrieve', auth()->user()->uuid) }}" height="40" width="40"/>
                  <div>
                    <label class="form-label">Upload new avatar</label>
                    <input type="file"
                            class="form-control bg-primary-lt"
                            name="avatar"
                            id="avatar"
                            value="{{auth()->user()->avatar}}">
                    <p class="text-muted">Allowed JPG, GIF or PNG. Max size of 800KB</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12 mb-3">
              <div class="card border-0">
                <div class="card-body">
                    @csrf
                    @method('PUT')
                    <div class="row">
                      <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name"
                               placeholder="First Name" value="{{auth()->user()->first_name}}" required>
                        @error('first_name')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                          This Field is required
                        </span>
                        @enderror
                      </div>
                      <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name"
                               placeholder="Last Name" value="{{auth()->user()->last_name}}" required>
                        @error('last_name')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                      </div>
                      <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                               placeholder="Email Address" value="{{auth()->user()->email}}" required>
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                      </div>
                      <div class="col-6 mb-3">
                        <label class="form-label">Birthday</label>
                        <div class="input-icon">
                          <input class="form-control @error('birthday') is-invalid @enderror" name="birthday"
                                 placeholder="2000-01-01" id="datepicker-icon" value="{{auth()->user()->birthday}}" required/>
                                 <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                                  <i class="ti ti-calendar icon"></i>
                                </span>
                        </div>
                        @error('birthday')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                      </div>
                      <div class="col-6 mb-3">
                        <label class="form-label">Phone <small class="text-muted">+{63}(000)000-00-00</small></label>
                        <input type="text" id="phone-mask" class="form-control @error('phone') is-invalid @enderror" name="phone"
                               placeholder="Phone Number" value="{{auth()->user()->phone}}" required>
                        @error('phone')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                      </div>
                      <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Position</label>
                        <input type="text" class="form-control @error('bio') is-invalid @enderror" name="bio"
                               placeholder="Position" value="{{auth()->user()->bio}}" required>
                        @error('bio')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                      </div>
                    </div>
                    <div class="card-footer border-0">
                      <div class="col-12 mt-2 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary me-3">Save Changes</button>
                        <button class="btn btn-secondary">Reset</button>
                      </div>
                    </div>
                </div>
              </div>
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

<script>
  // Example starter JavaScript for disabling form submissions if there are invalid fields
 (function () {
   'use strict'
 
   // Fetch all the forms we want to apply custom Bootstrap validation styles to
   var forms = document.querySelectorAll('.needs-validation')
 
   // Loop over them and prevent submission
   Array.prototype.slice.call(forms)
     .forEach(function (form) {
       form.addEventListener('submit', function (event) {
         if (!form.checkValidity()) {
           event.preventDefault()
           event.stopPropagation()
         }
 
         form.classList.add('was-validated')
       }, false)
     })
 })()
 </script>

{{-- Phone iMask --}}
<script>
  var phoneMask = IMask(
    document.getElementById('phone-mask'), {
      mask: '+{63}(000)000-00-00'
    });
</script>
<script type="text/javascript">
    function loadPreview(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();
          reader.onload = function (e) {
              $('#attachment-img-tag').attr('src', e.target.result);
          }
          reader.readAsDataURL(input.files[0]);
      }
    }

    $("#avatar").change(function(){
      loadPreview(this);
    });
  </script>
@endsection
