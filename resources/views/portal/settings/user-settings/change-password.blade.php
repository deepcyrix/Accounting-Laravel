@extends('_layouts.portal')

@section('title', 'Account Settings')

@section('content')
  <div class="container-xl">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('portal.settings.user-settings.account-settings-sidemenu')
        </div>
        <div class="col d-flex flex-column">
          <div class="card-body">
            <h2 class="mt-1 mb-4">Change Password</h2>
      <form method="POST" action="">          
              <div class="card-body">
                <div class="row">
                  <div class="col-12 mb-3">
                    <label class="form-label required">Old Password: </label>
                    <input type="password" name="current_password" class="form-control  " required placeholder="Enter Your Old Password">
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label required">New Password: </label>
                    <div class="input-group">
                      <input id="password" type="password" class="form-control  " name="password" required placeholder="Password">
                      
                      <button id="show_password" class="btn" type="button" style="padding:9px;">
                        <span class="eye-icon-password ti ti-eye"></span>
                      </button>
                    </div>
                  </div>
                  <div class="col-12 mb-3">
                    <label class="form-label required">Retype New Password: </label>
                    <div class="input-group">
                      <input type="password" id="password_confirmation"  name="password_confirmation" class="form-control  " required placeholder="Confirm Password">
                      <button id="show_confirm_password" class="btn" type="button" style="padding:9px;">
                        <span class="eye-icon ti ti-eye"></span>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
        </div>
        <div class="card-footer bg-transparent mt-auto">
          <div class="btn-list justify-content-end">
            <a href="#" class="btn btn-primary">
              Save New Password
            </a>
          </div>
        </div>
      </form>
      </div>
    </div>
  </div>
@endsection

@section('page-scripts')

<script src="http://prime91v2.test/js/jquery.min.js"></script>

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