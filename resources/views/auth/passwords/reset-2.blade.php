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
      
    <!-- STEP 1 (PASSWORD RESET): Input email address for a password reset link -->
          <div class="step-1">
            <div class="text-center mb-4">
              <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/images/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a>
            </div>
            <h2 class="card-title text-center mb-3">Forgot Password?</h2>
            <div class="mb-4">
              <div class="text-muted">Enter the email address associated with your account and we'll send you the password reset link.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Email address</label>
              <input type="email" class="form-control" placeholder="Enter email">
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Continue</button>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="{{ route('login-1') }}" tabindex="-1">Back to login</a>
            </div>
          </div>
    <!-- STEP 1 (PASSWORD RESET) END -->

    <!-- STEP 2 (PASSWORD RESET): Check email for a password reset link -->
          {{-- <div class="step-2">
            <div class="text-center mb-4">
              <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/images/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a>
            </div>
            <h2 class="card-title text-center mb-3">Check your email</h2>
            <div class="text-center mb-4">
              <div class="text-muted">
                We sent a password reset link to
                <p class="fw-bold">m.reyes@deepofficegroup.com</p>
              </div>
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Open email app</button>
            </div>
            <div class="text-center text-muted mt-3">
              Didn't receive the email? <a class="muted-link" href="#" tabindex="-1">Click here to resend</a>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="{{ route('login-1') }}" tabindex="-1">Back to login</a>
            </div>
          </div> --}}
    <!-- STEP 2 (PASSWORD RESET) END -->

    <!-- STEP 3 (PASSWORD RESET): Enter new password -->
          {{-- <div class="step-3">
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
          </div> --}}
    <!-- STEP 3 (PASSWORD RESET) END -->

    <!-- STEP 4 (PASSWORD RESET): Password Reset successful confirmation -->
          {{-- <div class="step-4">
            <div class="text-center mb-4">
              <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/images/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a>
            </div>
            <h2 class="card-title text-center mb-3">Password Reset Confirmed</h2>
            <div class="text-center mb-4">
              <div class="text-muted">
                Your password has been successfully reset. Click below to continue logging-in.
              </div>
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Back to Login</button>
            </div>
          </div>      --}}
    <!-- STEP 4 (PASSWORD RESET) END -->
        </div>
      </form>    
    </div>
  </div>
  
@endsection

@section("page-scripts")
  <script src="{{ asset('doi/js/scripts/functions/show-pass.js') }}"></script>
@endsection