@extends('_layouts.auth')

@section('title', 'Forgot Password')

@section('page-styles')
  <link href="{{ asset('doi/css/styles/pages/authentication/auth-style.css') }}" rel="stylesheet"/>
@endsection

@section('content')
  <div id="forgot-pass" class="page page-center">
    <div class="container-tight"> 
      <form class="card card-lg border-0" action="." method="get" autocomplete="off">
        <div class="card-body pt-5">
    <!-- STEP 2 (PASSWORD RESET): Check email for a password reset link -->
          <div class="step-2">
            <div class="text-center mb-4">
              <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/images/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a>
            </div>
            <h2 class="card-title text-center mb-3">Check your email</h2>
            <div class="text-center mb-4">
              <div class="text-muted">
                We sent a password reset link to
                <p class="fw-bold">{{ request()->input('email') }}</p>
              </div>
            </div>
            {{-- <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Open email app</button>
            </div> --}}
            <div class="text-center text-muted mt-3">
              Didn't receive the email? <a class="muted-link" href="{{ route('password.email', ['email' => request()->email]) }}" tabindex="-1">Click here to resend</a>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="{{ route('login') }}" tabindex="-1">Back to login</a>
            </div>
          </div>
    <!-- STEP 2 (PASSWORD RESET) END -->
        </div>
      </form>    
    </div>
  </div>
  
@endsection

@section("page-scripts")
  <script src="{{ asset('doi/js/scripts/functions/show-pass.js') }}"></script>
@endsection