@extends('_layouts.auth')

@section('title', 'Recovery Code')

@section('page-styles')
  <link href="{{ asset('doi/css/styles/pages/authentication/auth-style.css') }}" rel="stylesheet"/>
@endsection

@section('content')
  <div class="page">
    <div class="row g-0 flex-fill h-100">

      <div id="two-factor-auth" class="col-12 col-lg-6 col-xl-7 d-none d-lg-flex">
      </div>
      <div id="login-form" class="col-12 col-lg-6 col-xl-5 bg-white d-flex align-items-center justify-content-center text-center overflow-auto py-5">
        <div class="container px-5">
          <div class="text-center mb-4">
            <a href="#" class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/images/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a>
          </div>
          <h2 class="card-title mb-3">Two-Factor Authentication</h2>
          <div class="mb-4">
            <div>
              <p>Please confirm your account by entering the recovery code. </p>
              <p class="text-muted">Take note that the recovery code can only be used once. Once you've entered it and completed the verification process, it will no longer be valid for future use.</p>
            </div>
          </div>
          <form method="POST" action="{{ route('two-factor.login') }}" role="form">
            @csrf
            <div class="mb-3 px-lg-4">
              <input id="recovery_code" type="recovery_code" class="form-control @error('recovery_code') is-invalid @enderror" name="recovery_code" required autocomplete="current-recovery_code" autofocus>
              @error('recovery_code')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
            </div>
            <div class="form-footer px-lg-4">
              <button id="otpBtn" type="submit" class="btn btn-primary w-100">Submit</button>
            </div>

            <div class="text-muted mt-3 px-lg-4">
              Return to <a href="{{ route('two-factor.login') }}">Two-Factor challenge</a> instead.
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
@endsection
