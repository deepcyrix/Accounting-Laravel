@extends('_layouts.auth')

@section('title', 'Forgot Password')

@section('page-styles')
  <link href="{{ asset('doi/css/styles/pages/authentication/auth-style.css') }}" rel="stylesheet"/>
@endsection

@section('content')
  <div id="forgot-pass" class="page page-center">
    <div class="container-tight">
      <form class="card card-lg border-0" action="{{ route('password.email') }}" method="post" autocomplete="off">
        @csrf
        <div class="card-body pt-5">

    <!-- STEP 1 (PASSWORD RESET): Input email address for a password reset link -->
          <div class="step-1">
            <div class="text-center mb-4">
              {{-- <a href="/" class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/images/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a> --}}
              @include('_layouts.sections.branding.logo')
            </div>
            <h2 class="card-title text-center mb-3">Forgot Password?</h2>
            <div class="mb-4">
              <div class="text-muted">Enter the email address associated with your account and we'll send you the password reset link.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Email address</label>
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email" value="{{ request()->email }}" autocomplete="email" autofocus>
              @error('email')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Continue</button>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="{{ route('login') }}" tabindex="-1">Back to login</a>
            </div>
          </div>
    <!-- STEP 1 (PASSWORD RESET) END -->
        </div>
      </form>
    </div>
  </div>

@endsection