@extends('_layouts.'. userside())

@section('title', 'Change Password')

@section('page-styles')
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('account.partials.settings-sidemenu')
      </div>
      <div class="col d-flex flex-column">
        <form method="POST" class="needs-validation" novalidate action="{{ route('user-password.update') }}">
          @csrf
          @method('PUT')
          <div class="card-body">
            <h2 class="mt-1">Change Password</h2>
            <div class="text-muted mb-4">
              Your new password must be different to previously used passwords.
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-12 mb-3">
                  <label class="form-label required">Old Password: </label>
                  <input type="password" name="current_password" class="form-control   @error('current_password','updatePassword') is-invalid @enderror" required placeholder="Enter Your Old Password">
                  @error('current_password','updatePassword')
                  @include('_partials.validation', [
                    'invalid' => 'enter old password'
                  ])
                  <!-- @error('current_password','updatePassword')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{$message}}</strong>
                    </span>
                  @enderror -->
                </div>
                <div class="col-12 mb-3">
                  <label class="form-label required">New Password: </label>
                  <div class="input-group">
                    <input id="password" type="password" class="form-control  @error('password','updatePassword') is-invalid @enderror" name="password" required placeholder="Password">
                    <button id="show_password" class="btn" type="button" style="padding:9px;">
                      <span class="eye-icon-password ti ti-eye"></span>
                    </button>
                    @include('_partials.validation', [
                      'invalid' => 'enter your new password'
                    'invalid' => 'enter new password'
                    ])
                  </div>
                  <!-- @error('password','updatePassword')
                    <span class="text-danger small" role="alert">
                      <strong>{{$message}}</strong>
                    </span>
                  @enderror -->
                </div>
                <div class="col-12 mb-3">
                  <label class="form-label required">Retype New Password: </label>
                  <div class="input-group">
                    <input type="password" id="password_confirmation"  name="password_confirmation" class="form-control  @error('password_confirmation','updatePassword') is-invalid @enderror" required placeholder="Confirm Password">
                    <button id="show_confirm_password" class="btn" type="button" style="padding:9px;">
                      <span class="eye-icon ti ti-eye"></span>
                    </button>
                    @include('_partials.validation', [
                    'invalid' => 'retype new password'
                    ])
                  </div>
                  <!-- @error('password_confirmation','updatePassword')
                    <span class="text-danger small" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror -->
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer bg-transparent mt-auto">
            <div class="btn-list justify-content-end">
              <button type="submit" class="btn btn-primary">
                Save New Password
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
<script src="{{asset('doi/js/core/jquery.min.js')}}"></script>

<script>
  $('#show_password').on("mousedown", function functionName() {
    $('#password').attr('type', 'text');
    $('.eye-icon-password').removeClass('ti-eye').addClass('ti-eye-off');
  }).on("mouseup", function () {
    $('#password').attr('type', 'password');
    $('.eye-icon-password').removeClass('ti-eye-off').addClass('ti-eye');
  });
</script>

<script>
  $('#show_confirm_password').on("mousedown", function functionName() {
    $('#password_confirmation').attr('type', 'text');
    $('.eye-icon').removeClass('ti-eye').addClass('ti-eye-off');
  }).on("mouseup", function () {
    $('#password_confirmation').attr('type', 'password');
    $('.eye-icon').removeClass('ti-eye-off').addClass('ti-eye');
  });
</script>

@endsection
