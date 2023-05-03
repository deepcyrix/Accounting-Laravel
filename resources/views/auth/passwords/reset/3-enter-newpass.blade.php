@extends('__layouts.auth.auth')

@section('title', 'Forgot Password')

@section('page-styles')
  <link href="{{ asset('doi/css/styles/pages/authentication/auth-style.css') }}" rel="stylesheet"/>
@endsection

@section('content')
  <div id="forgot-pass" class="page page-center">
    <div class="container-tight"> 
      <form class="card card-lg border-0" action="." method="get" autocomplete="off">
        <div class="card-body pt-5">
    <!-- STEP 3 (PASSWORD RESET): Enter new password -->
          <div class="step-3">
            <div class="text-center mb-4">
              <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/images/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a>
            </div>
            <h2 class="card-title text-center mb-3">Reset your Password</h2>
            <div class="mb-4">
              <div class="text-muted">
                Your new password must be different to previously used passwords.
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">
              Password
              </label>
              <div class="input-group input-group-flat">
                <input type="password" class="form-control"  placeholder="Password"  autocomplete="off">
                <span class="input-group-text">
                  <a href="#" class="link-secondary" title="Show password" data-bs-toggle="tooltip">
                    <i class="ti ti-eye icon"></i>
                  </a>
                </span>
              </div>
            </div> 
            <div class="mb-2">
              <label class="form-label">
              Confirm password
              </label>
              <div class="input-group input-group-flat">
                <input type="password" class="form-control"  placeholder="Confirm password"  autocomplete="off">
                <span class="input-group-text">
                  <a href="#" class="link-secondary" title="Show password" data-bs-toggle="tooltip">
                    <i class="ti ti-eye icon"></i>
                  </a>
                </span>
              </div>
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Reset Password</button>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="{{ route('login-1') }}" tabindex="-1">Back to login</a>
            </div>  
          </div>
    <!-- STEP 3 (PASSWORD RESET) END -->
        </div>
      </form>    
    </div>
  </div>
  
@endsection

@section("page-scripts")
  <script src="{{ asset('doi/js/scripts/functions/show-pass.js') }}"></script>
@endsection