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
    <!-- STEP 4 (PASSWORD RESET): Password Reset successful confirmation -->
          <div class="step-4">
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
          </div>     
    <!-- STEP 4 (PASSWORD RESET) END -->
        </div>
      </form>    
    </div>
  </div>
  
@endsection

@section("page-scripts")
  <script src="{{ asset('doi/js/scripts/functions/show-pass.js') }}"></script>
@endsection