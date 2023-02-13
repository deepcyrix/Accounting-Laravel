@extends('_layouts.portal')

@section('title', 'Account Settings')

@section('content')

  {{-- <div class="page-body"> --}}
    <div class="container-xl">
      <div class="card">
        <div class="row g-0">
          <div class="col-3 d-md-block border-end">
            @include('portal.settings.user-settings.account-settings-sidemenu')
          </div>
          <div class="col d-flex flex-column">
            <div class="card-body">
              <h2 class="mt-1 mb-4">My Account</h2>
                <div class="d-flex py-1 align-items-center">
                  {{-- if image is available --}}
                  {{-- <img class="avatar avatar-xl me-3" 
                  id="attachment-img-tag" 
                  src="{{ asset('assets/avatars/000m.jpg') }}" 
                  height="40" width="40"> --}}
                  {{-- if no uploaded image: get the first letters of user's first and last names --}}
                  <span class="avatar avatar-xl me-3">MC</span>
                <div>
                  <label class="form-label">Upload your profile image</label>
                  <input type="file" class="form-control" name="avatar" id="avatar" value="">
                  <p class="text-muted">Allowed JPG, GIF or PNG. Max size of 800KB</p>
                  </div>
                </div>
                
              <h3 class="card-title mt-4 text-primary">Profile Information</h3>
              <div class="row g-3 mb-3">
                <div class="col-md">
                  <div class="form-label">First Name: </div>
                  <input type="text" class="form-control" placeholder="First Name" value="">
                </div>
                <div class="col-md">
                  <div class="form-label">Middle Name: </div>
                  <input type="text" class="form-control" placeholder="Middle Name" value="">
                </div>
                <div class="col-md">
                  <div class="form-label">Last Name: </div>
                  <input type="text" class="form-control" placeholder="Last Name" value="">
                </div>
                <div class="col-md">
                  <div class="form-label">Suffix: </div>
                  <input type="text" class="form-control" placeholder="Suffix" value="">
                </div>
              </div>
              <div class="row mt-3 mb-3">
                <div class="col-md">
                  <label class="form-label">Position</label>
                  <input type="text" class="form-control" name=""
                    placeholder="Position" value="">
                </div>
                <div class="col-md">
                  <div class="form-label">Birthday: </div>
                  <div class="input-icon">
                    <input class="form-control @error('birthday') is-invalid @enderror" name="birthday"
                      placeholder="2000-01-01" id="datepicker-icon" value=""/>
                      <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                      <i class="ti ti-calendar icon"></i>
                    </span>
                  </div>
                </div>
              <h3 class="card-title mt-4 text-primary">Contact Information</h3>
              <div class="row mb-2">
                <div class="col-md">
                  <label class="form-label">Phone <small class="text-muted"></small></label>
                  <input type="text" id="phone-mask" class="form-control" name="phone"
                    placeholder="Phone Number" value="">
                </div>
                <div class="col-md mb-2">
                  <div class="form-label">Email: </div>
                  <input type="email" placeholder="Email Address" class="form-control" value="">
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
  {{-- </div> --}}
@endsection